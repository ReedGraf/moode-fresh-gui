/*!
 * SPDX-License-Identifier: GPL-3.0-or-later
 * Copyright 2014 The moOde audio player project / Tim Curtis
*/

// Navigation of the player page. Each view has an address (#album, #radio, #playback...) so plain
// links open it and the Back button of the browser works.
const VIEWS = {
	home: {panel: '#home-panel', nav: 'home', title: 'Home'},
	album: {panel: '#library-panel', nav: 'library', title: 'Library', tab: '.album-view-btn'},
	tag: {panel: '#library-panel', nav: 'library', title: 'Library', tab: '.tag-view-btn'},
	folder: {panel: '#folder-panel', nav: 'library', title: 'Library', tab: '.folder-view-btn'},
	radio: {panel: '#radio-panel', nav: 'radio', title: 'Radio'},
	playlist: {panel: '#playlist-panel', nav: 'playlist', title: 'Playlists'},
	search: {panel: '#search-panel', nav: 'search', title: 'Search'}
};
const HOME_CARDS = 12; // Per section
const SEARCH_RESULTS = 12;

// Called once the settings are loaded
function initViews() {
	var saved = currentView.split(',');
	var hash = location.hash.slice(1);
	currentView = '';
	if (['playback', 'queue', ''].includes(hash) || !(hash.split('-')[0] in VIEWS || hash == 'library')) {
		// Open the last view, and Now Playing on top of it if that was open
		var view = saved.pop();
		showView(view in VIEWS ? view : 'home');
		if (saved.length || hash == 'playback' || hash == 'queue') {
			showPlayback(hash == 'queue');
		}
		showModal(hash);
	} else {
		route();
	}
	window.addEventListener('hashchange', route);
	document.body.classList.add('ready');
}

function route() {
	var view = location.hash.slice(1);
	if (view == 'library') { // Last used library view
		view = SESSION.json['lib_fv_only'] == 'on' ? 'folder' : (localStorage.getItem('libView') || 'album');
		history.replaceState(null, '', '#' + view);
	}
	if (view == 'playback' || view == 'queue') {
		// Close goes back when this page can, see closePlayback()
		UI.canGoBack = view == 'queue' || currentView.indexOf('playback') != 0;
		showPlayback(view == 'queue');
	} else if (view == 'album-tracks') {
		showView('album', LIB.filters.albums.length > 0);
	} else if (view in VIEWS) {
		showView(view);
	} else {
		showModal(view);
	}
}

// What Settings links to: #update-library, #clockradio, #preferences or #preferences-<section>
function showModal(name) {
	if (name == 'clockradio') {
		$('#clockradio-link').click();
	} else if (name == 'update-library') {
		$('#menu-settings + ul a[data-cmd="update_library"]').click();
	} else if (name.indexOf('preferences') == 0) {
		$('#menu-settings + ul a[data-cmd="preferences"]').click();
		$('#preferences-modal .h5').filter(function() {
			return $(this).text().toLowerCase().replace(' ', '') == name.split('-')[1];
		}).first().parent().addClass('active').siblings('.accordian').removeClass('active');
	} else {
		return;
	}
	// So the same link works again
	history.replaceState(null, '', '#' + (currentView.indexOf('playback') == 0 ? 'playback' : currentView));
}

function showView(view, albumOpen = false) {
	var v = VIEWS[view];
	// Now Playing only covers a view: when it closes the view is still as it was
	var changed = currentView.split(',').pop() != view;

	$('body').removeClass('np q');
	$('#content .tab-pane').removeClass('active');
	$(v.panel).addClass('active');
	$('#shell-nav a').removeClass('active').removeAttr('aria-current');
	$('#shell-nav a[data-nav="' + v.nav + '"]').addClass('active').attr('aria-current', 'page');
	$('#view-title').text(v.title);
	$('#lib-tabs').toggle(v.nav == 'library');
	$('#lib-tabs a').removeClass('active').attr('aria-selected', 'false');
	$(v.tab).addClass('active').attr('aria-selected', 'true');

	if (currentView != view) {
		currentView = view;
		SESSION.json['current_view'] = view;
		$.post('command/cfg-table.php?cmd=upd_cfg_system', {'current_view': view});
	}
	if (v.nav == 'library') {
		localStorage.setItem('libView', view);
	}
	setColors();

	if (view == 'album' || view == 'tag') {
		$('#library-panel').toggleClass('covers', view == 'album').toggleClass('tag', view == 'tag')
			.toggleClass('album-open', albumOpen);
		$('#top-columns').toggleClass('nogenre', SESSION.json['library_show_genres'] != 'Yes');
		if (albumOpen) {
			$('#lib-file, #trackscontainer').scrollTop(0);
		}
		setLibMenuAndHeader();
	}
	if (view == 'home') {
		renderHome();
	}
	if (!changed) {
		return;
	}
	if (view == 'folder') {
		$('#db-refresh').click();
	} else if (view == 'search') {
		$('#search-all').trigger('focus');
	} else if (view == 'radio' && !$('#container-radio-browser').hasClass('hide')) {
		rbOnViewActive();
	} else if (!albumOpen) {
		lazyLode(view);
	}
}

// Now Playing. On small screens the queue is a page of its own, on large ones it is always shown.
function showPlayback(queue) {
	if (currentView.indexOf('playback') != 0) {
		currentView = 'playback,' + currentView;
		SESSION.json['current_view'] = currentView;
		$.post('command/cfg-table.php?cmd=upd_cfg_system', {'current_view': currentView});
		setColors();
	}
	$('body').addClass('np').toggleClass('q', queue);
	$('#np-title').text(queue ? 'Queue' : 'Now playing');
	$('#playback-panel').addClass('active');
	if (SESSION.json['playlist_art'] == 'Yes') {
		lazyLode('playqueue');
	}
	customScroll('playqueue', parseInt(MPD.json['song']), 0);
}

function closePlayback() {
	if (UI.canGoBack) {
		history.back();
	} else {
		location.hash = $('body').hasClass('q') ? 'playback' : currentView.split(',').pop();
	}
}

function toggleQueue() {
	if ($('body').hasClass('np') && $('#playback-queue').is(':visible')) {
		$('#queue-btn').is(':visible') && closePlayback();
	} else {
		location.hash = 'queue';
	}
}

// Open the page of an album
function openAlbum(key) {
	if (!selectAlbum(key)) {
		// Hidden by a filter
		clearLibSelection();
		if (!selectAlbum(key)) {
			return;
		}
	}
	location.hash = 'album-tracks';
}
function showAlbumOfFile(file) {
	if (typeof(RADIO.json[file]) !== 'undefined') {
		getRVHeaderCount(); // Points UI.radioPos at the station
		location.hash = 'radio';
		return;
	}
	var song = allSongs.find(function(song) {return song.file == file;});
	if (song) {
		openAlbum(song.key);
	}
}
// List the albums of an artist
function showArtist(name) {
	clearLibSelection();
	var pos = filteredArtists.indexOf(encodeHTMLEntities(name));
	pos = pos == -1 ? filteredArtists.indexOf(name) : pos;
	if (pos == -1) {
		$('#search-all').val(name);
		searchAll();
		location.hash = 'search';
		return;
	}
	UI.libPos = [-1, -1, pos, -1];
	if (currentView.split(',').pop() == 'tag') {
		lazyLode('tag');
	}
	location.hash = 'tag';
}

//
// Home and Search
//

function card(attr, img, title, sub) {
	return '<li><button class="card" ' + attr + '><span class="thumbHW"><img loading="lazy" src="' + img + '" alt=""></span>' +
		'<span class="card-title">' + title + '</span>' + (sub ? '<span class="card-sub">' + sub + '</span>' : '') + '</button></li>';
}
function albumCard(album) {
	return card('data-album="' + encodeHTMLEntities(album.key) + '"', album.imgurl, album.album, album.album_artist);
}
// Radio stations and playlists are read from their grids, a click on a card is a click in the grid
function gridCards(selector) {
	return $(selector).map(function() {
		var img = $(this).find('img');
		return card('data-item="' + this.id + '"', encodeHTMLEntities(img.attr('data-original') || img.attr('src')),
			$(this).find('.station-name, .playlist-name').html(), '');
	}).get();
}
function section(title, link, linkText, cards) {
	return cards.length == 0 ? '' : '<section><div class="section-head"><h2>' + title + '</h2>' +
		(link ? '<a class="btn" href="' + link + '">' + linkText + '</a>' : '') +
		'</div><ul class="cards">' + cards.join('') + '</ul></section>';
}

function renderHome() {
	var albums = allAlbums.slice().sort(function(a, b) {
		return b.last_modified - a.last_modified;
	}).slice(0, HOME_CARDS).map(albumCard);
	var favorites = gridCards($('#radio-covers li').filter(function() {
		return $(this).find('.station-type').text().substring(0, 1) == 'f';
	}).slice(0, HOME_CARDS));

	$('#home-panel').html(
		section('Recently added', '#album', 'All albums', albums) +
		section(favorites.length ? 'Favorite stations' : 'Radio stations', '#radio', 'All stations',
			favorites.length ? favorites : gridCards($('#radio-covers li[data-path]').slice(0, HOME_CARDS))) +
		section('Playlists', '#playlist', 'All playlists', gridCards($('#playlist-covers li[data-path]').slice(0, HOME_CARDS)))
	);
}
function searchAll() {
	var query = encodeHTMLEntities($('#search-all').val().trim()).toLowerCase();
	if (query.length < 2) {
		$('#search-results').html('');
		return;
	}
	var has = function(str) {return String(str).toLowerCase().includes(query);};
	var some = function(array, test) { // First matches only, a library can have 100K songs
		var found = [];
		for (var i = 0; i < array.length && found.length < SEARCH_RESULTS; i++) {
			test(array[i]) && found.push(array[i]);
		}
		return found;
	};
	var artists = some(allArtists, has).map(function(artist) {
		return '<li><button class="btn" data-artist="' + artist + '"><i class="fa-regular fa-sharp fa-user-music"></i> ' + artist + '</button></li>';
	});
	var songs = some(allSongs, function(song) {return has(song.title);}).map(function(song) {
		return '<li data-path="' + encodeHTMLEntities(song.file) + '" data-toggle="context" data-target="#context-menu-search-item">' +
			'<span class="row-title">' + song.title + '</span><span class="row-sub">' + song.artist.join(', ') + ' – ' + song.album + '</span></li>';
	});
	var settings = some(settingsList(), function(item) {return has(item.name + ' ' + item.keys);}).map(function(item) {
		return '<li><a class="btn" href="' + item.url + '"><i class="fa-regular fa-sharp fa-gear"></i> ' + item.name + ' <span class="row-sub">' + item.group + '</span></a></li>';
	});
	var list = function(title, rows, type) {
		return rows.length == 0 ? '' : '<section><div class="section-head"><h2>' + title + '</h2></div><ul class="' + type + '">' + rows.join('') + '</ul></section>';
	};
	var named = function(selector) {
		return gridCards($(selector).filter(function() {
			return has($(this).find('.station-name, .playlist-name').html());
		}).slice(0, SEARCH_RESULTS));
	};
	$('#search-results').html(
		(list('Artists', artists, 'chips') +
		section('Albums', '', '', some(allAlbums, function(album) {return has(album.album) || has(album.album_artist);}).map(albumCard)) +
		list('Songs', songs, 'rows') +
		section('Radio', '', '', named('#radio-covers li[data-path]')) +
		section('Playlists', '', '', named('#playlist-covers li[data-path]')) +
		list('Settings', settings, 'chips')) ||
		'<p class="empty">Nothing found. Advanced search looks in more tags, such as composer and year.</p>'
	);
}

jQuery(document).ready(function($) { 'use strict';
	// Placeholder links must not change the address
	$(document).on('click', 'a[href="#notarget"]', function(e) {
		e.preventDefault();
	});

	$('#playback-switch').click(closePlayback);
	$('#album-back').click(function() {
		currentView == 'album' ? location.hash = 'album' : showColumn('albums');
	});
	$('#album-actions button[data-cmd]').click(function() {
		$('#context-menu-lib-album a[data-cmd="' + $(this).data('cmd') + '"]').click();
	});

	$('#home-panel, #search-panel').on('click', '[data-album]', function() {
		openAlbum(decodeHTMLEntities($(this).attr('data-album')));
	}).on('click', '[data-item]', function() {
		$('#' + $(this).attr('data-item') + ' img').click();
	}).on('click', '[data-artist]', function() {
		showArtist(decodeHTMLEntities($(this).attr('data-artist')));
	}).on('click', 'li[data-path]', function() {
		UI.dbEntry[0] = $(this).data('path');
	});

	var timer;
	$('#search-all').on('input', function() {
		clearTimeout(timer);
		timer = setTimeout(searchAll, 150);
	});
});
