<?php
/*
 * SPDX-License-Identifier: GPL-3.0-or-later
 * Copyright 2014 The moOde audio player project / Tim Curtis
*/

// Return MPD queue
function getPlayqueue($resp) {
	if (is_null($resp)) {
		debugLog('getPlayqueue(): Returned null');
		return null;
	} else {
		$queue = array();
		$line = strtok($resp,"\n");
		$idx = -1;

		while ($line) {
			list ($element, $origValue) = explode(': ', $line, 2);

			$value = htmlEsc($origValue);

			if ($element == 'file') {
				$idx++;
				$queue[$idx]['file'] = getStationUrl($origValue);
				$level = stripos(dirname($origValue), '.cue', -4) === false ? 1 : 2;
				$queue[$idx]['cover_hash'] = substr($origValue, 0, 4) == 'http' ? '' : md5(dirname($origValue, $level));
				$queue[$idx]['fileext'] = getSongFileExt($origValue);
				$queue[$idx]['TimeMMSS'] = formatSongTime($queue[$idx]['Time']);
			} else {
				if ($element == 'Genre' || $element == 'Artist' || $element == 'AlbumArtist' || $element == 'Conductor' || $element == 'Performer') {
					// Return only the first of multiple occurrences of the following tags
					if (!isset($queue[$idx][$element])) {
						$queue[$idx][$element] = $value;
					}
				} else {
					// All other tags
					$queue[$idx][$element] = $value;
				}
			}

			$line = strtok("\n");
		}
	}
	// DEBUG:
	//workerLog(print_r($queue, true));
	return array_map('formatRadioTitle', $queue);
}

// Return the value of the tag
function getPlayqueueItemTag($resp, $tag) {
	$tags = array();
	$line = strtok($resp, "\n");

	while ($line) {
		list($element, $value) = explode(': ', $line, 2);
		$tags[$element] = $value;
		$line = strtok("\n");
	}

	return $tags[$tag];
}

// Add one item (song file, playlist, radio station, directory) to the Queue
function addItemToQueue($path) {
	$ext = getSongFileExt($path);
	$pl_extensions = array('m3u', 'pls', 'cue');
	//workerLog('path=' . $path . ', ext=(' . $ext . ')');

	if ((in_array($ext, $pl_extensions) && !isCueTrack($path)) || isSavedPlaylist($path)) {
		// Use load for saved playlist, cue sheet, radio station
		//(!str_contains($path, '/') && !in_array($path, ROOT_DIRECTORIES))) { // saved playlist
		if (str_contains($path, 'RADIO')) {
			// Radio station special case: Check for playlist as URL
			$pls = file_get_contents(MPD_MUSICROOT . $path);
			$url = parseDelimFile($pls, '=')['File1'];
			$ext = substr($url, -4);
			if ($ext == '.pls' || $ext == '.m3u') {
				$path = $url;
			}
		}
		$cmd = 'load';
	} else {
		// Use add for song file or directory
		$cmd = 'add';
	}

	return $cmd . ' "' . escapeDblQuotes(html_entity_decode($path)) . '"';
}

function isSavedPlaylist($path) {
	if (!str_contains($path, '/') && !in_array($path, ROOT_DIRECTORIES)) {
		phpSession('open');
		$_SESSION['lib_recent_playlist'] = $path;
		phpSession('close');
		$isSavedPlaylist = true;
	} else {
		$isSavedPlaylist = false;
	}
	return $isSavedPlaylist;
}

function updLibRecentPlaylistVar($value) {
	phpSession('open');
	$_SESSION['lib_recent_playlist'] = $value;
	phpSession('close');
}

// Add group of song files to the Queue (Tag/Album view)
function addGroupToQueue($songs) {
	$cmds = array();

	foreach ($songs as $song) {
		array_push($cmds, 'add "' . escapeDblQuotes(html_entity_decode($song)) . '"');
	}

	return $cmds;
}

// Find a file or album in the Queue
function findInQueue($sock, $tag, $search) {
	sendMpdCmd($sock, 'playlistfind ' . $tag . ' "' . escapeDblQuotes($search) . '"');
	$resp = readMpdResp($sock);

	if ($resp == "OK\n") {
		// MPD may have removed the trailing slash, see getStationUrl()
		return $tag == 'file' && substr($search, 0, 4) == 'http' && substr($search, -1) == '/' ?
			findInQueue($sock, $tag, substr($search, 0, -1)) : ''; // Not found
	}

	$queue = array();
	$line = strtok($resp, "\n");

	if ($tag == 'file') {
		// Return position
		while ($line) {
			list ($element, $value) = explode(": ", $line, 2);
			if ($element == 'Pos') {
				$queue['Pos'] = $value;
				break;
			}

			$line = strtok("\n");
		}
	} else if ($tag == 'album') {
		// Return files and positions
		$i = 0;
		while ($line) {
			list ($element, $value) = explode(": ", $line, 2);
			if ($element == 'file') {
				$queue[$i]['file'] = $value;
			}
			if ($element == 'Pos') {
				$queue[$i]['Pos'] = $value;
				$i++;
			}

			$line = strtok("\n");
		}
	}

	return $queue;
}

//
// Shuffle reorders the Queue itself instead of using MPD random play, so the Queue shows what plays next
//

function isQueueShuffled() {
	return file_exists(QUEUE_ORDER_JSON);
}

// Return the files in the Queue from position $start, the keys are the MPD song ids
function getQueueFiles($sock, $start = 0) {
	sendMpdCmd($sock, 'playlistinfo ' . $start . ':');
	$files = array();
	foreach (explode("\n", readMpdResp($sock)) as $line) {
		if (strncmp($line, 'file: ', 6) == 0) {
			$file = substr($line, 6);
		} else if (strncmp($line, 'Id: ', 4) == 0) {
			$files[substr($line, 4)] = $file;
		}
	}
	return $files;
}

// The current song moves to the top and the others follow in random order
function shuffleQueue($sock) {
	$lock = lockQueueOrder();
	$cmds = array('random 0');
	if (!isQueueShuffled()) {
		$files = getQueueFiles($sock);
		file_put_contents(QUEUE_ORDER_JSON, json_encode(array_values($files), JSON_INVALID_UTF8_SUBSTITUTE));
		$status = getMpdStatus($sock);
		if (count($files) > 1) {
			if (isset($status['song'])) {
				array_push($cmds, 'move ' . $status['song'] . ' 0', 'shuffle 1:');
			} else {
				array_push($cmds, 'shuffle');
			}
		}
	}
	chainMpdCmds($sock, $cmds);
	fclose($lock);
}

// Return to the order before the shuffle, songs that are not in it stay at the end
function unshuffleQueue($sock) {
	$lock = lockQueueOrder();
	$cmds = array('random 0');
	if (isQueueShuffled()) {
		$ids = array();
		foreach (getQueueFiles($sock) as $id => $file) {
			$ids[$file][] = $id;
		}
		$pos = 0;
		foreach (json_decode(file_get_contents(QUEUE_ORDER_JSON), true) ?? array() as $file) {
			if (!empty($ids[$file])) {
				array_push($cmds, 'moveid ' . array_shift($ids[$file]) . ' ' . $pos++);
			}
		}
		unlink(QUEUE_ORDER_JSON);
	}
	chainMpdCmds($sock, $cmds);
	fclose($lock);
}

// Run commands that add items to the end of the Queue. When shuffle is on the added items are shuffled.
// $keepFirst: the first item was clicked and has to play first
function chainQueueCmds($sock, $cmds, $keepFirst = false) {
	if (isQueueShuffled()) {
		$lock = lockQueueOrder();
		$isAdd = function($cmd) {return preg_match('/^(clear$|add |load )/', $cmd) == 1;};
		$start = $cmds[0] == 'clear' ? 0 : (int)getMpdStatus($sock)['playlistlength'];
		chainMpdCmds($sock, array_values(array_filter($cmds, $isAdd)));
		$cmds = array_values(array_filter($cmds, function($cmd) use ($isAdd) {return !$isAdd($cmd);}));

		$added = array_values(getQueueFiles($sock, $start));
		$order = $start == 0 ? array() : (json_decode(file_get_contents(QUEUE_ORDER_JSON), true) ?? array());
		file_put_contents(QUEUE_ORDER_JSON, json_encode(array_merge($order, $added), JSON_INVALID_UTF8_SUBSTITUTE));
		if (count($added) > ($keepFirst ? 2 : 1)) {
			array_unshift($cmds, 'shuffle ' . ($start + ($keepFirst ? 1 : 0)) . ':');
		}
		fclose($lock);
	}
	chainMpdCmds($sock, $cmds);
}

// Two requests must not change the order at the same time
function lockQueueOrder() {
	$lock = fopen(sys_get_temp_dir() . '/moode_queue_order.lock', 'c');
	flock($lock, LOCK_EX);
	return $lock;
}

// Turn off auto-shuffle and consume mode
function turnOffAutoShuffle($sock) {
	phpSession('open');
	phpSession('write', 'ashuffle', '0');
	phpSession('close');

	sysCmd('killall -s 9 ashuffle > /dev/null');

	sendMpdCmd($sock, 'consume 0');
	$resp = readMpdResp($sock);
}

// Update toggle songid for clear_ and  commands
function putToggleSongId($pos) {
	phpSession('open');
	phpSession('write', 'toggle_songid', $pos);
	phpSession('close');
}
