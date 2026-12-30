/*!
 * SPDX-License-Identifier: GPL-3.0-or-later
 * Copyright 2014 The moOde audio player project / Tim Curtis
*/

// Where every setting lives. Used by the Settings page, the menu beside each config page and Search.
// name, url, what is in there (shown under the name, and searched), options: adv = listed under Advanced, feat = FEAT_ bit
// #section is the heading on the page in lower case with dashes, renderSettings() adds the ids
const SETTINGS_GROUPS = [
	{name: 'Library', icon: 'album-collection', page: '/lib-config.php', items: [
		['Network music folders', '/lib-config.php#remote-nas-sources', 'NAS, SMB and NFS shares'],
		['Drives in this player', '/lib-config.php#locally-attached-drives', 'USB, SATA and NVMe drives'],
		['Update the library', '/index.php#update-library', 'Look for new, changed and removed music now'],
		['How the library is shown', '/index.php#preferences-library', 'What a tap on an album does, sorting, artist and genre columns, filters'],
		['Cover art', '/index.php#preferences-coverart', 'Search priority, resolution, thumbnails in lists, radio covers'],
		['Music database', '/lib-config.php#music-database', 'Regenerate, analyze, automatic update, tag cache', {adv: true}],
		['Thumbnail generator', '/lib-config.php#thumbnail-generator', 'Update or regenerate the album cover thumbnail cache', {adv: true}],
		['Radio Cover+', '/rcp-config.php', 'Cover art for radio stations', {adv: true}]
	]},
	{name: 'Sound & EQ', icon: 'speaker', page: '/snd-config.php', items: [
		['Output device', '/snd-config.php#audio-output', 'DAC, I2S and HAT, USB audio, volume type and range'],
		['Playback and volume', '/snd-config.php#mpd-options', 'Autoplay, auto-shuffle, crossfade, volume step limit, maximum volume, dB display, HTTP streaming'],
		['Equalizers and DSP', '/snd-config.php#digital-signal-processing-dsp', 'CamillaDSP, graphic EQ, parametric EQ, crossfeed, room correction'],
		['ALSA options', '/snd-config.php#alsa-options', 'Max volume, output mode, loopback, polarity inversion', {adv: true}],
		['MPD settings', '/mpd-config.php', 'DSD, SoX resampling, ReplayGain, normalize, buffers, proxy', {adv: true}],
		['CamillaDSP', '/cdsp-config.php', 'Configurations, convolution files, pipeline editor, headbox', {adv: true}],
		['Graphic EQ curves', '/eqg-config.php', '10-band equalizer', {adv: true}],
		['Parametric EQ curves', '/eqp-config.php', '12-band equalizer', {adv: true}]
	]},
	{name: 'Streaming & Inputs', icon: 'tower-broadcast', page: '/ren-config.php', items: [
		['Bluetooth', '/ren-config.php#bluetooth', 'Turn on, name, pairing, speakers', {feat: 'FEAT_BLUETOOTH'}],
		['AirPlay', '/ren-config.php#airplay', 'Play from an iPhone, iPad or Mac', {feat: 'FEAT_AIRPLAY'}],
		['Spotify Connect', '/ren-config.php#spotify-connect', 'Play from the Spotify app', {feat: 'FEAT_SPOTIFY'}],
		['Spotify Soloist', '/ren-config.php#spotify-soloist', 'Spotify lossless', {feat: 'FEAT_SOLOIST'}],
		['Qobuz Connect', '/ren-config.php#qobuz-connect', 'Play from the Qobuz app', {feat: 'FEAT_QOBUZ'}],
		['UPnP', '/ren-config.php#upnp-client-for-mpd', 'Play from UPnP and DLNA apps', {feat: 'FEAT_UPMPDCLI'}],
		['Squeezelite', '/ren-config.php#squeezelite', 'Lyrion Music Server player', {feat: 'FEAT_SQUEEZELITE'}],
		['Plexamp', '/ren-config.php#plexamp', 'Plex player', {feat: 'FEAT_PLEXAMP'}],
		['RoonBridge', '/ren-config.php#roonbridge', 'Roon endpoint', {feat: 'FEAT_ROONBRIDGE'}],
		['Multiroom', '/trx-config.php', 'Send music to other moOde players, or receive it', {feat: 'FEAT_MULTIROOM'}],
		['Input select', '/inp-config.php', 'Analog and S/PDIF inputs', {feat: 'FEAT_INPSOURCE'}],
		['Bluetooth devices', '/blu-config.php', 'Scan, pair, trust, connect', {adv: true, feat: 'FEAT_BLUETOOTH'}],
		['AirPlay options', '/apl-config.php', 'Shairport Sync', {adv: true, feat: 'FEAT_AIRPLAY'}],
		['Spotify Connect options', '/spo-config.php', 'Bitrate, volume, cache', {adv: true, feat: 'FEAT_SPOTIFY'}],
		['Spotify Soloist options', '/sol-config.php', 'Bitrate, session, cache', {adv: true, feat: 'FEAT_SOLOIST'}],
		['Qobuz Connect options', '/qbz-config.php', 'Quality, volume', {adv: true, feat: 'FEAT_QOBUZ'}],
		['UPnP options', '/upp-config.php', 'Qobuz and Tidal logins', {adv: true, feat: 'FEAT_UPMPDCLI'}],
		['Squeezelite options', '/sqe-config.php', 'Codecs, buffers', {adv: true, feat: 'FEAT_SQUEEZELITE'}]
	]},
	{name: 'Network', icon: 'network-wired', page: '/net-config.php', items: [
		['Wi-Fi', '/net-config.php#wireless', 'Wireless network, SSID, password, country'],
		['Ethernet', '/net-config.php#ethernet', 'Wired network, IP address, gateway, DNS'],
		['Hotspot', '/net-config.php#hotspot', 'Access point when no network is found'],
		['Share music files', '/sys-config.php#file-sharing', 'SMB (Samba), NFS and DLNA servers'],
		['Web access and SSH', '/sys-config.php#security', 'HTTPS, certificate, SSH, XSS detection', {adv: true}]
	]},
	{name: 'Appearance & Displays', icon: 'palette', page: '/per-config.php', items: [
		['Theme and text size', '/index.php#preferences-appearance', 'Theme, accent color, cover backdrop, font size'],
		['Now Playing', '/index.php#preferences-playback', 'Extra metadata, play history, search site, now playing icon'],
		['Cover view', '/index.php#preferences-coverview', 'Screen saver, clock, layout, automatic display'],
		['Attached displays', '/per-config.php#attached-displays', 'HDMI and DSI screens, Peppy meter, brightness, rotation, on-screen keyboard'],
		['Volume knobs and remotes', '/per-config.php#volume-controllers', 'USB volume knob, rotary encoder'],
		['GPIO buttons and LCD', '/per-config.php#other-peripherals', 'Buttons, LCD updater', {adv: true}],
		['GPIO pins', '/gpio-config.php', 'What each button does', {adv: true, feat: 'FEAT_GPIO'}],
		['Peppy meter settings', '/peppy-config.php', 'VU meter and spectrum', {adv: true, feat: 'FEAT_PEPPYDISPLAY'}]
	]},
	{name: 'System', icon: 'server', page: '/sys-config.php', items: [
		['Software update', '/sys-config.php#software-update', 'Check for and install a new release'],
		['Names, time zone and keyboard', '/sys-config.php#general', 'Host name, player name, notifications'],
		['Clock radio and sleep timer', '/index.php#clockradio', 'Wake up to music, alarm'],
		['Backup and restore', '/sys-config.php#backup-restore', 'Save or load the settings of this player'],
		['Startup and power', '/sys-config.php#startup-options', 'CPU governor, power saving, fan, LEDs, ready script, WiFi and Bluetooth adapters', {adv: true}],
		['MQTT', '/mqtt-config.php', 'Home automation, Home Assistant', {adv: true}],
		['Logs', '/sys-config.php#logs', 'Startup, system and play history logs, debug logging', {adv: true}]
	]}
];

// All settings that this player has
function settingsList() {
	var list = [];
	SETTINGS_GROUPS.forEach(function(group) {
		group.items.forEach(function(item) {
			var options = item[3] || {};
			if (!options.feat || (SESSION.json['feat_bitmask'] & SETTINGS_FEATS[options.feat])) {
				list.push({group: group.name, name: item[0], url: item[1], keys: item[2], adv: options.adv === true});
			}
		});
	});
	return list;
}
const SETTINGS_FEATS = {
	FEAT_AIRPLAY, FEAT_SQUEEZELITE, FEAT_UPMPDCLI, FEAT_QOBUZ, FEAT_ROONBRIDGE, FEAT_INPSOURCE, FEAT_SPOTIFY,
	FEAT_GPIO, FEAT_PLEXAMP, FEAT_BLUETOOTH, FEAT_MULTIROOM, FEAT_PEPPYDISPLAY, FEAT_SOLOIST
};

// Config pages: the Settings page itself, or the menu beside a page
function renderSettings() {
	var list = settingsList();
	var link = function(item, sub) {
		return '<li><a href="' + item.url + '">' + item.name + (sub ? '<span>' + item.keys + '</span>' : '') + '</a></li>';
	};
	var advanced = function(items, sub, open) {
		return items.length == 0 ? '' : '<details' + (open ? ' open' : '') + '><summary>Advanced</summary><ul>' +
			items.map(function(item) {return link(item, sub);}).join('') + '</ul></details>';
	};
	var icon = function(group) {
		return '<i class="fa-regular fa-sharp fa-' + group.icon + '"></i> ';
	};

	if ($('#settings-groups').length) {
		$('#settings-groups').html(SETTINGS_GROUPS.map(function(group) {
			var items = list.filter(function(item) {return item.group == group.name;});
			return '<section><h2>' + icon(group) + group.name + '</h2><ul>' +
				items.filter(function(item) {return !item.adv;}).map(function(item) {return link(item, true);}).join('') + '</ul>' +
				advanced(items.filter(function(item) {return item.adv;}), true) + '</section>';
		}).join(''));

		$('#settings-filter').on('input', function() {
			var filter = $(this).val().trim().toLowerCase();
			$('#settings-groups li').each(function() {
				$(this).toggle($(this).text().toLowerCase().includes(filter));
			});
			$('#settings-groups details').prop('open', filter != '');
			$('#settings-groups section, #settings-groups details').each(function() {
				$(this).toggle($(this).find('li').filter(function() {return this.style.display != 'none';}).length > 0);
			});
		});
		return;
	}

	// Sections can be linked to
	$('.container legend').each(function() {
		if (!this.id) {
			this.id = $(this).contents().first().text().trim().toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/-$/, '');
		}
	});

	$('#container').prepend('<nav id="settings-nav" aria-label="Settings"></nav>');
	var showMenu = function() {
		var here = list.find(function(item) {return item.url == location.pathname + location.hash;}) ||
			list.find(function(item) {return item.url == location.pathname;});
		var page = (SETTINGS_GROUPS.find(function(group) {return group.page == location.pathname;}) ||
			SETTINGS_GROUPS.find(function(group) {return group.page == $('#config-back').attr('href').split('#')[0];}) || {}).name;
		var current = here ? here.group : page;
		$('#settings-nav').html(SETTINGS_GROUPS.map(function(group) {
			if (group.name != current) {
				return '<a href="' + group.page + '">' + icon(group) + group.name + '</a>';
			}
			var items = list.filter(function(item) {return item.group == group.name;});
			return '<a class="active" href="' + group.page + '">' + icon(group) + group.name + '</a><ul>' +
				items.filter(function(item) {return !item.adv;}).map(function(item) {return link(item);}).join('') + '</ul>' +
				advanced(items.filter(function(item) {return item.adv;}), false, here && here.adv);
		}).join(''));
		if (here) {
			$('#settings-nav li a').filter(function() {return $(this).attr('href') == here.url;}).addClass('active');
		}
	};
	showMenu();
	$(window).on('hashchange', showMenu);

	// Stay at the same place when a setting is saved, the whole page is sent
	$('.container form').on('submit', function() {
		sessionStorage.setItem('settingsPlace', location.pathname + ' ' + $('#container').scrollTop());
	});
	var place = (sessionStorage.getItem('settingsPlace') || '').split(' ');
	sessionStorage.removeItem('settingsPlace');

	document.fonts.ready.then(function() {
		// The section ids did not exist when the browser looked for them
		var target = document.getElementById(location.hash.slice(1));
		if (place[0] == location.pathname) {
			$('#container').scrollTop(place[1]);
		} else if (target) {
			target.scrollIntoView();
		}
	});
}
