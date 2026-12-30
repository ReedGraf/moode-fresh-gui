<!--
/*
 * SPDX-License-Identifier: GPL-3.0-or-later
 * Copyright 2014 The moOde audio player project / Tim Curtis
 * Copyright 2013 The tsunamp player ui / Andrea Coiutti & Simone De Gregori
*/
-->
<!--removeIf(GENINDEXDEV)-->

<?php
	$result = sqlRead('cfg_system', sqlConnect(), 'sessionid');
	session_id($result[0]['value']);
	$returnVal = session_start();
	//debugLog('header.php: session_start() = ' . (($returnVal) ? 'true' : 'false') . ', sessionid = ' . $result[0]['value']);
	if (empty($_SESSION['csrf_token'])) {
		$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
	}
?>
<!--endRemoveIf(GENINDEXDEV)-->
<!DOCTYPE html>
<html lang="en">
<head>
	<title><?php echo $_SESSION['browsertitle']; ?></title>

	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, viewport-fit=cover, user-scalable=no">

	<!-- RESOURCES -->
	<!-- Common CSS -->
	<!-- build:css css/styles.min.css -->
	<link href="css/bootstrap.css" rel="stylesheet">
	<link href="css/bootstrap-select.css" rel="stylesheet">
	<link href="css/flat-ui.css" rel="stylesheet">
	<link href="css/jquery.pnotify.default.css" rel="stylesheet">
	<link href="css/fa-brands.css" rel="stylesheet">
	<!--link href="css/fa-duotone.css" rel="stylesheet"-->
	<link href="css/fa-fontawesome.css" rel="stylesheet">
	<link href="css/fa-light.css" rel="stylesheet">
	<link href="css/fa-regular.css" rel="stylesheet">
	<link href="css/fa-sharp-light.css" rel="stylesheet">
	<link href="css/fa-sharp-regular.css" rel="stylesheet">
	<link href="css/fa-sharp-solid.css" rel="stylesheet">
	<link href="css/fa-solid.css" rel="stylesheet">
	<!--link href="css/fa-thin.css" rel="stylesheet"-->
	<link href="css/panels.css" rel="stylesheet">
	<link href="css/configs.css" rel="stylesheet">
	<link href="css/moode.css" rel="stylesheet">
	<link href="css/media.css" rel="stylesheet">
	<link href="css/shell.css" rel="stylesheet">
	<link href="css/osk.css" rel="stylesheet">
	<link href="css/analog-clock.css" rel="stylesheet">
	<!-- endbuild -->

	<!-- Common JS -->
	<!-- build:js js/lib.min.js defer -->
	<script src="js/jquery-4.0.0.js"></script>
	<script src="js/bootstrap.js" defer></script>
	<script src="js/bootstrap-select.js" defer></script>
	<script src="js/jquery.pnotify.js" defer></script>
	<script src="js/notify.js" defer></script>
	<script src="js/html-entities.js" defer></script>
	<script src="js/playerlib.js" defer></script>
	<script src="js/settings-index.js" defer></script>
	<script src="js/links.js" defer></script>
	<script src="js/osk.js" defer></script>
	<script src="js/analog-clock.js" defer></script>
	<!-- endbuild -->

	<!-- Headbox, a separate bundle because it's also used by headbox.php -->
	<!-- build:js js/headbox.min.js defer -->
	<script src="js/headbox.js" defer></script>
	<!-- endbuild -->

	<!-- Playback / Library -->
	<!--removeIf(GENINDEXDEV)-->
	<?php if ($section == 'index') { ?>
	<!--endRemoveIf(GENINDEXDEV)-->
		<!-- build:js js/main.min.js defer -->
		<script src="js/jquery.scrollTo.js" defer></script>
		<script src="js/jquery.lazyload.js" defer></script>
		<script src="js/jquery.md5.js" defer></script>
		<script src="js/bootstrap-contextmenu.js" defer></script>
		<script src="js/shell.js" defer></script>
		<script src="js/scripts-library.js" defer></script>
		<script src="js/scripts-panels.js" defer></script>
		<script src="js/radio-browser.js" defer></script>
		<!-- endbuild -->
	<!-- Configs -->
	<!--removeIf(GENINDEXDEV)-->
	<?php } else { ?>
	<!--endRemoveIf(GENINDEXDEV)-->
		<!--removeIf(NOCONFIGSECTION)-->
		<!-- build:js js/config.min.js defer -->
		<!-- CONFIGBLOCKSECTION_BEGIN -->
		<script src="js/custom_radio.js" defer></script>
		<script src="js/i18n/_messages.en.js" defer></script>
		<script src="js/application.js" defer></script>
		<script src="js/scripts-configs.js" defer></script>
		<!-- CONFIGBLOCKSECTION_END -->
		<!-- endbuild -->
		<!--endRemoveIf(NOCONFIGSECTION)-->

	<!--removeIf(GENINDEXDEV)-->
	<?php }
		// INSTALL DISPLAY MESSAGES FUNCTION, IS ACTUALY CALLED AFTER onready by applicatio.js  |scripts-panels.js
		if (isset($_SESSION['notify']['title']) && $_SESSION['notify']['title'] != '') {
			uiNotify($_SESSION['notify']);
			$_SESSION['notify']['title'] = '';
			$_SESSION['notify']['msg'] = '';
			$_SESSION['notify']['duration'] = NOTIFY_DURATION_DEFAULT;
		}
	?>
	<!--endRemoveIf(GENINDEXDEV)-->

	<!-- MOBILE APP ICONS -->
	<!-- Apple -->
	<meta name="apple-mobile-web-app-capable" content="yes">
	<meta name="apple-mobile-web-app-status-bar-style" content="black">
	<meta name="theme-color" content="rgb(32,32,32)"> <!-- NOTE: As of IOS 18 this tag is not supported and no longer functions-->
	<link rel="apple-touch-icon" sizes="180x180" href="/v5-apple-touch-icon.png">
	<link rel="mask-icon" href="/v5-safari-pinned-tab.svg" color="#5bbad5">
	<!-- Android/Chrome -->
	<link rel="icon" type="image/png" sizes="32x32" href="/v5-favicon-32x32.png">
	<link rel="icon" type="image/png" sizes="16x16" href="/v5-favicon-16x16.png">
	<!--link rel="manifest" href="/site.webmanifest"-->
	<!-- Microsoft -->
	<meta name="msapplication-TileColor" content="#da532c">
</head>


<!--DELETE:body onorientationchange="javascript:location.reload(true); void 0;"-->
<body class="<?php echo $section == 'index' ? 'player' : 'settings'; ?>">
	<!-- SPLASH SCREEN -->
	<div id="splash">
		<div>moOde</div>
	</div>

	<!-- ALBUM COVER BACKDROP -->
	<div aria-label="Album Cover Backdrop" id="cover-backdrop"></div>
	<div id="context-backdrop"></div>

	<!-- MAIN NAVIGATION -->
	<?php $navBase = $section == 'index' ? '' : '/index.php'; ?>
	<nav id="shell-nav" aria-label="Main">
		<a class="shell-brand" href="<?php echo $navBase; ?>#home" tabindex="-1" aria-hidden="true">moOde</a>
		<a data-nav="home" href="<?php echo $navBase; ?>#home"><i class="fa-solid fa-sharp fa-house"></i><span>Home</span></a>
		<a data-nav="library" href="<?php echo $navBase; ?>#library"><i class="fa-solid fa-sharp fa-album-collection"></i><span>Library</span></a>
		<a data-nav="radio" href="<?php echo $navBase; ?>#radio"><i class="fa-solid fa-sharp fa-radio"></i><span>Radio</span></a>
		<a data-nav="playlist" href="<?php echo $navBase; ?>#playlist"><i class="fa-solid fa-sharp fa-list-music"></i><span>Playlists</span></a>
		<a data-nav="search" href="<?php echo $navBase; ?>#search"><i class="fa-solid fa-sharp fa-magnifying-glass"></i><span>Search</span></a>
		<a data-nav="settings" href="/settings.php"<?php echo $section == 'index' ? '' : ' class="active" aria-current="page"'; ?>><i class="fa-solid fa-sharp fa-gear"></i><span>Settings</span></a>
	</nav>

	<!-- INPUT SOURCE INDICATOR -->
	<div id="inpsrc-indicator" class="inpsrc">
		<div id="inpsrc-backdrop"></div>
		<div id="inpsrc-style"></div>
		<div id="inpsrc-cover"></div>
		<div id="inpsrc-msg" class="inpsrc-msg-default"></div>
		<div id=inpsrc-metadata-parent>
			<div id="inpsrc-metadata"></div>
		</div>
		<div id="inpsrc-metadata-refresh"></div>
	</div>

	<!-- HEADER -->
	<div id="panel-header" role="banner">
		<?php if ($section == 'index') { ?>
		<h1 id="view-title"></h1>
		<div id="lib-tabs" class="tabs" role="tablist" aria-label="Library views">
			<a class="album-view-btn" role="tab" href="#album">Albums</a>
			<a class="tag-view-btn" role="tab" href="#tag">Artists</a>
			<a class="folder-view-btn" role="tab" href="#folder">Folders</a>
		</div>
		<?php } else { ?>
		<a id="config-back" class="btn" href="<?php echo $_SESSION['config_back_link'] ?>"><i class="fa-regular fa-sharp fa-arrow-left"></i><span>Back</span></a>
		<h1 id="view-title">Settings</h1>
		<?php } ?>

		<div id="header-icons">
		<div id="multiroom-sender" class="context-menu"><a class="btn" href="#notarget" data-cmd="multiroom_rx_modal"><i class="fa-solid fa-sharp fa-speakers"></i></a></div>

		<?php
			if ($section == 'index' && $_SESSION['camilladsp'] != "off") {
				require_once __DIR__ . '/inc/cdsp.php';
				$cdsp = new CamillaDsp($_SESSION['camilladsp'], $_SESSION['cardnum'], $_SESSION['camilladsp_quickconv']);
				$cdspConfigs = $cdsp->getAvailableConfigs();
		?>
		<div class="dropdown" id="dropdown-cdsp-btn">
			<a aria-label="Menu" class="dropdown-toggle btn" id="menu-cdsp" role="button" data-toggle="dropdown" data-target="#" href="#notarget">
				<i class="fa-solid fa-sharp fa-square-sliders-vertical"></i>
			</a>
			<ul id="dropdown-cdsp-menu" class="dropdown-menu cdsp-menu-background" role="menu" aria-labelledby="menu-settings_x">
			<?php
				foreach ($cdspConfigs as $configFile=>$configName) {
					$menuSeparator = $configName == 'Quick convolution filter' ? ' menu-separator' : '';
					$checkMark = $_SESSION['camilladsp'] == $configFile ? '<span id="menu-check-cdsp"><i class="fa-solid fa-sharp fa-check"></i></span>' : '';
					echo '<li class="context-menu dropdown-cdsp-line' . $menuSeparator .
						'"><a href="#notarget" data-cmd="camilladsp_config" data-cdspconfig="' .
						$configFile . '" data-cdsplabel="' . $configName . '">' . ucfirst($configName) .
						$checkMark . '</a></li>';
				}
			?>
			</ul>
		</div>
		<?php } ?>

		<div aria-label="Open headbox" id="icon-headbox-open"><a class="btn" href="#notarget"><i class="fa-solid fa-sharp fa-headphones"></i></a></div>

		<div aria-label="Update notification" id="updater-notification"><a class="btn" href="#notarget"><i class="fa-solid fa-sharp fa-info-circle"></i></a></div>
		<div aria-label="Busy" class="busy-spinner"><svg xmlns='http://www.w3.org/2000/svg' width='42' height='42' viewBox='0 0 42 42' stroke='#fff'><g fill='none' fill-rule='evenodd'><g transform='translate(3 3)' stroke-width='4'><circle stroke-opacity='.35' cx='18' cy='18' r='18'/><path d='M36 18c0-9.94-8.06-18-18-18'><animateTransform attributeName='transform' type='rotate' from='0 18 18' to='360 18 18' dur='1s' repeatCount='indefinite'/></path></g></g></svg></div>

		<i aria-label="Clock radio on" id="clockradio-icon" class="fa-solid fa-sharp fa-alarm-clock clockradio-off"></i>

		<!-- MAIN MENU -->
		<div class="dropdown">
			<a aria-label="Menu" class="dropdown-toggle btn target-blank-link" id="menu-settings" role="button" data-toggle="dropdown" data-target="#" href="#notarget"><i class="fa-regular fa-sharp fa-ellipsis-vertical"></i></a>
			<ul class="dropdown-menu" role="menu" aria-labelledby="menu-settings">
				<li id="menu-header-player-name" class="context-menu menu-separator"><a href="#notarget" data-cmd="player_info"><?php echo $_SESSION['browsertitle']; ?></a></li>
				<?php if ($section == 'index') { ?>
					<li><a href="#configure-modal" data-toggle="modal"><i class="fa-solid fa-sharp fa-gear-complex sx"></i>Configure</a></li>
					<li class="context-menu menu-separator"><a href="#notarget" data-cmd="preferences"><i class="fa-solid fa-sharp fa-pen sx"></i>Preferences</a></li>
					<li class="context-menu"><a href="#notarget" data-cmd="update_library"><i class="fa-solid fa-sharp fa-sync sx"></i>Update library</a></li>
					<li id="dashboard-menu-item"><a href="javascript:$('#dashboard-modal .modal-body').load('dashboard.php',function(e){$('#dashboard-modal').modal('show');}); void 0"><i class="fa-solid fa-sharp fa-grid sx"></i>Dashboard</a></li>
					<?php if ($_SESSION['camilladsp'] != "off") {?>
						<li><a href="cdsp-config.php"><i class="fa-solid fa-sharp fa-square-sliders-vertical sx"></i>CamillaDSP</a></li>
					<?php } ?>
					<li id="bluetooth-hide"><a href="blu-config.php"><i class="fa-light fa-brands fa-bluetooth sx"></i>Bluetooth</a></li>
					<li><a href="javascript:audioInfoPlayback()"><i class="fa-solid fa-sharp fa-music sx"></i>Audio info</a></li>
					<li id="playhistory-hide" class="context-menu"><a href="#notarget" data-cmd="viewplayhistory"><i class="fa-solid fa-sharp fa-book sx"></i>Play history</a></li>
					<li class="context-menu"><a href="#notarget" data-cmd="quickhelp"><i class="fa-solid fa-sharp fa-info sx"></i>Quick help</a></li>
					<li class="menu-separator"><a href="javascript:location.reload(true); void 0"><i class="fa-solid fa-sharp fa-redo sx"></i>Refresh</a></li>
					<li><a href="#power-modal" data-toggle="modal"><i class="fa-solid fa-sharp fa-power-off sx"></i>Power</a></li>
				<?php } else { ?>
					<li class="context-menu menu-separator"><a href="#configure-modal" data-toggle="modal"><i class="fa-solid fa-sharp fa-gear-complex sx"></i>Configure</a></li>
					<li><a href="javascript:audioInfoPlayback()"><i class="fa-solid fa-sharp fa-music sx"></i>Audio info</a></li>
					<li id="sysinfo-menu-item"><a href="javascript:$('#sysinfo-modal .modal-body').load('sysinfo.php',function(e){$('#sysinfo-modal').modal('show');}); void 0"><i class="fa-solid fa-sharp fa-file-alt sx"></i>System info</a></li>
					<li class="context-menu"><a href="#notarget" data-cmd="quickhelp"><i class="fa-solid fa-sharp fa-info sx"></i>Quick help</a></li>
					<li class="context-menu"><a href="https://github.com/moode-player/docs/blob/main/setup_guide.md#setup-guide-" class="target-blank-link" target="_blank"><i class="fa-solid fa-sharp fa-info sx"></i>Setup guide</a></li>
					<li class="context-menu menu-separator"><a href="#notarget" data-cmd="aboutmoode"><i class="fa-solid fa-sharp fa-info sx"></i>About</a></li>
					<li><a href="javascript:location.reload(true); void 0"><i class="fa-solid fa-sharp fa-redo sx"></i>Refresh</a></li>
					<li><a href="#power-modal" data-toggle="modal"><i class="fa-solid fa-sharp fa-power-off sx"></i>Power</a></li>
				<?php } ?>
			</ul>
		</div>
		</div>
	</div>

	<!-- PLAYBAR: one set of playback controls, it grows when Now Playing is open (body.np) -->
	<?php if ($section == 'index') { ?>
	<div id="panel-footer" role="region" aria-label="Player">
		<div id="playbar">
			<div id="playbar-info">
				<a id="playbar-switch" href="#playback" aria-label="Open Now Playing">
					<span id="playbar-cover"></span>
					<span id="playbar-title">
						<span id="playbar-currentsong"></span>
						<span id="playbar-currentalbum"></span>
					</span>
				</a>
			</div>
			<div id="playbar-controls">
				<button class="btn btn-toggle random" data-cmd="random" aria-label="Shuffle"><i class="fa-regular fa-sharp fa-shuffle"></i></button>
				<button class="btn prev" aria-label="Previous"><i class="fa-solid fa-sharp fa-backward-step"></i></button>
				<button class="btn play" aria-label="Play or pause"><i class="fa-solid fa-sharp fa-play"></i></button>
				<button class="btn next" aria-label="Next"><i class="fa-solid fa-sharp fa-forward-step"></i></button>
				<button class="btn btn-toggle repeat" data-cmd="repeat" aria-label="Repeat queue"><i class="fa-regular fa-sharp fa-repeat"></i></button>
			</div>
			<div id="playbar-timeline">
				<button id="playbar-countdown" class="btn" aria-label="Switch between time played and time left">00:00</button>
				<input id="timetrack" class="range" type="range" min="0" max="1000" value="0" step="1" aria-label="Position in track">
				<span id="playbar-live">Live</span>
				<span id="playbar-total"></span>
			</div>
			<div id="playbar-toggles">
				<button class="btn add-item-to-favorites" aria-label="Add to favorites"><i class="fa-regular fa-sharp fa-heart"></i><span>Favorite</span></button>
				<button class="btn ralbum" aria-label="Random album"><i class="fa-regular fa-sharp fa-dice"></i><span>Random album</span></button>
				<button class="btn coverview" aria-label="Full screen cover"><i class="fa-regular fa-sharp fa-tv"></i><span>Cover view</span></button>
				<button class="btn playback-context-menu" data-toggle="context" data-target="#context-menu-playback" aria-label="More playback options"><i class="fa-regular fa-sharp fa-ellipsis"></i><span>More</span></button>
				<button class="btn" id="queue-btn" aria-label="Queue"><i class="fa-regular fa-sharp fa-list-ol"></i><span>Queue</span></button>
			</div>
			<div class="volume-ctl">
				<button class="btn volume-mute" aria-label="Mute"><i class="fa-solid fa-sharp fa-volume"></i></button>
				<button class="btn volume-step" data-step="-1" aria-label="Volume down"><i class="fa-regular fa-sharp fa-minus"></i></button>
				<input class="range volume-slider" type="range" min="0" max="100" value="0" step="1" aria-label="Volume">
				<button class="btn volume-step" data-step="1" aria-label="Volume up"><i class="fa-regular fa-sharp fa-plus"></i></button>
				<span class="volume-text"><span class="volume-level"></span><span class="volume-display-db"></span></span>
			</div>
		</div>
	</div>
	<?php } ?>

	<!-- COVERVIEW QUEUE -->
	<div id="cv-playqueue">
		<ul class="cv-playqueue"></ul>
	</div>

	<!-- Only included when generate index.html for developmed purpose -->
	<!--=include templates/indextpl.html -->
	<!--=include footer.php -->

<!-- make wellformed html; correct unclosed body and html (normally done by footer ) -->
<!-- GEN_DEV_INDEX_TAG
	</body>
</html>
GEN_DEV_INDEX_TAG -->
