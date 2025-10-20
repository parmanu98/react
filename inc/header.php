<!doctype html>
<html lang="en">
<head>
	<!-- Required meta tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

	<!-- CSS -->
	<link href="//fonts.googleapis.com/css?family=Open+Sans:400,600,700&display=swap" rel="stylesheet">
    <link href="css/production.min.css" rel="stylesheet" type="text/css" />
    <link href="css/custom.css" rel="stylesheet" type="text/css" />
    <link rel="icon" href="//www.idmerit.com/wp-content/uploads/2018/03/cropped-IDMerit_Favicon-32x32.jpg" sizes="32x32" />

    <script src="js/messenger-setup.js"></script>

	<title><?php echo $config['title']; ?></title>
</head>
<body>
	<div class="layout">
        <div class="top-bar">
            <div id="menu-toggle" class="visible-xs visible-sm"></div>
            <div class="branded-logo">
                <img src="images/ID-logo.png" alt="IDMERIT" />
            </div>

            <div class="top-bar-right">
                <div class="hidden-xs hidden-sm publish-doc"></div>
                <div class="code-languages">
                    <label for="code-languages">LANGUAGE</label>
                    <select name="code-languages" id="code-languages">
                    	<?php foreach ($config['code-languages'] as $language) : ?>
            			<?php if (!empty($language['active'])) : ?>
        				<?php
        				$dataLang = (strpos($language['value'], '-') > 0) ? substr($language['value'], 0, strpos($language['value'], '-')) : $language['value'];
        				?>
                		<option value="<?php echo $language['value']; ?>" <?php echo ($language['value'] == $config['default-code-language']) ? 'selected="selected"': ''; ?> data-lang="<?php echo $dataLang; ?>"><?php echo $language['label']; ?></option>
                		<?php endif; ?>
                    	<?php endforeach; ?>
                    </select>
                </div>
                <div class="public-col">
                    &nbsp;
                    <!-- <div class="globe public hidden-xs">Public</div> -->
                </div>
                <button type="button" class="btn pm-btn pm-btn-secondary settings-toggle visible-xs">
                    <span class="icon settings-icon"></span>
                </button>
            </div>
        </div>


