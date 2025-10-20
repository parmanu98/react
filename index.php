<?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
setlocale(LC_ALL, 'en_US.UTF-8');

include_once __DIR__ . '/inc/config.php';
include_once __DIR__ . '/inc/helper.php';
include_once __DIR__ . '/vendor/autoload.php';

$mdParser = new Parsedown();
$mdParser->setMarkupEscaped(true);

$ajaxURL = ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? "https" : "http") . "://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$ajaxURL = str_replace(basename(__FILE__), '', $ajaxURL) . 'inc/ajax.php';

$description = '';
$variables = array();

$allLinks = array();
$introLinks = array();
$itemLinks = array();
$requestLinks = array();

$dataIds = array();
$countryCodeOld = '';
$linkIdLast = '';
$collection = json_decode(json_encode(""));
$collectionAuth = '';

if ($config['collection-type'] == 'csv' || $config['collection-type'] == 'database') {
    $introLinks = $config['introLinks'];
    $itemLinks = $config['itemLinks'];
    $requestLinks = $config['requestLinks'];
    setAllLinks();

    if (!empty($itemLinks['authentication'])) {
        $collectionAuth = file_get_contents('./collections/' . $config['collection-authentication']);
        $collectionAuth = json_decode($collectionAuth);
    }
} else {
    $collection = file_get_contents('./collections/' . $config['collection-json']);
    $collection = json_decode($collection);

    if (property_exists($collection, 'variable') && !empty($collection->variable)) {
        foreach ($collection->variable as $key => $variable) {
            $variableKey = $variable->key;
            $variableValue = $variable->value;

            $variables[$variableKey] = $variableValue;
        }
    }

    if (property_exists($collection, 'info') && property_exists($collection->info, 'description') && !empty($collection->info->description)) {
        $description = $mdParser->text($collection->info->description);
        $description = str_replace(array('<h5>', '</h5>'), array('<h6>', '</h6>'), $description);
        $description = str_replace(array('<h4>', '</h4>'), array('<h5>', '</h5>'), $description);
        $description = str_replace(array('<h3>', '</h3>'), array('<h4>', '</h4>'), $description);
        $description = str_replace(array('<h2>', '</h2>'), array('<h3>', '</h3>'), $description);
        $description = str_replace(array('<h1>', '</h1>'), array('<h2>', '</h2>'), $description);

        $links = explode('# ', strval($collection->info->description));

        if (!empty($links)) {
            array_shift($links);

            foreach ($links as $key => $link) {
                $link = str_replace(chr(10), ';', $link);
                $linkLabel = convert_to_utf8_recursively(trim(substr($link, 0, strpos($link, ';'))));

                if (substr_count($linkLabel, '#') <= 1) {
                    $linkLabel = convert_to_utf8_recursively(trim(trim($linkLabel, '#')));
                    $linkId = strtolower(trim(str_replace(array(' ', '_'), '-', $linkLabel), '-'));
                    $linkId = getUniqueLinkId($linkId);

                    $introLinks[$linkId] = $linkLabel;
                    $allLinks[$linkId] = $linkLabel;

                    $description = str_replace('>' . $linkLabel . '</h', ' id="' . $linkId . '">' . $linkLabel . '</h', $description);
                }
            }
        }

        $description = replaceVariables($description);
    }
}
?>

<?php include_once __DIR__ . '/inc/header.php'; ?>

<input type="hidden" name="ajax_url" id="ajax_url" value="<?php echo $ajaxURL; ?>" />

<div class="container-fluid no-gutter header-padding">
    <div class="row no-gutter">
        <div class="col-xs-12 info no-gutter">
            <div class="pm-persistent-notification-container"></div>
            <div class="pm-global-notification-container"></div>
            <div id="error-view"></div>
            <div id="doc-body" class="">
                <div class="row row-no-padding row-eq-height collection-item" id="intro">
                    <div class="col-md-6 col-xs-12 section">
                        <div class="api-information">
                            <?php if ($config['collection-type'] == 'csv' || $config['collection-type'] == 'database'): ?>

                            <?php if (!empty($config['collection-title'])): ?>
                            <div class="collection-name">
                                <h1><?php echo $config['collection-title']; ?></h1>
                            </div>
                            <?php endif; ?>

                            <?php if (!empty($config['description'])): ?>
                            <div class="collection-description">
                                <?php echo $config['description']; ?>
                            </div>
                            <?php endif; ?>

                            <?php else: ?>

                            <?php if (!empty($collection) && property_exists($collection->info, 'name') && !empty($collection->info->name)): ?>
                            <div class="collection-name">
                                <h1><?php echo $collection->info->name; ?></h1>
                            </div>
                            <?php endif; ?>

                            <?php if (!empty($description)): ?>
                            <div class="collection-description">
                                <?php echo $description; ?>
                            </div>
                            <?php endif; ?>

                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="col-md-6 col-xs-12 examples">&nbsp;</div>
                </div>

                <?php if ($config['collection-type'] == 'database'): ?>

                    <?php
                    $batch_id = 0;

                    try {
                        $mysqli = get_mysqli();
                    var_dump($mysqli); exit;
                        $queryBatchId = "SELECT max(batch_id) AS batch_id_max FROM mastersheet";
                        $resBatchId = $mysqli->query($queryBatchId);

                        if ($resBatchId) {
                            $row = $resBatchId->fetch_object();
                            if ($row) {
                                $batch_id = intval($row->batch_id_max);
                            }
                            $resBatchId->close();
                        }

                        $queryDbData = "SELECT * FROM mastersheet WHERE batch_id = $batch_id AND status = 'active' ORDER BY countryname, source";
                        $resDbData = $mysqli->query($queryDbData);

                        // You can now fetch data from $resDbData safely
                    } catch (mysqli_sql_exception $e) {
                        echo "Database error: " . $e->getMessage();
                    } catch (Exception $e) {
                        echo "General error: " . $e->getMessage();
                    }
                    ?>

                <?php if ($resDbData = $mysqli->query($queryDbData)): ?>
                <div class="collection-items">
                    <?php
                    if (!empty($collectionAuth)) {
                        getItemHTML($collectionAuth, '', true);
                    }

                    while ($rowDbData = $resDbData->fetch_assoc()) {
                        getItemHTMLFromCSV($rowDbData);
                    }
                    ?>
                </div>
                <?php $resDbData->close(); ?>
                <?php endif; ?>

                <?php elseif ($config['collection-type'] == 'csv'): ?>

                <?php
                $csv = false;
                $csvDir = './csv';

                if (is_dir($csvDir)) {
                    $csvFiles = scandir($csvDir, 1);
                    $csv = fopen($csvDir . '/' . $csvFiles[0], 'r');
                }
                ?>

                <?php if (!empty($csv)): ?>
                <div class="collection-items">
                    <?php
                    if (!empty($collectionAuth)) {
                        getItemHTML($collectionAuth, '', true);
                    }

                    $cntCsv = 0;

                    while (false !== ($item = fgetcsv($csv, 0, chr(9)))) {
                        $cntCsv++;

                        if ($cntCsv == 1) {
                            $sourceStatusKey = array_search('statusexplorationonboardingactiveinactive', $item);
                            $countryCodeKey = array_search('country_code', $item);
                        } else if (!empty($item[$countryCodeKey]) && !empty($item[$sourceStatusKey]) && strtolower(trim($item[$sourceStatusKey])) == 'active') {
                            getItemHTMLFromCSV($item);
                        }
                    }
                    ?>
                </div>
                <?php fclose($csv); ?>
                <?php endif; ?>

                <?php else: ?>

                <?php if (!empty($collection) && property_exists($collection, 'item') && !empty($collection->item)): ?>
                <div class="collection-items">
                    <?php foreach ($collection->item as $item): ?>
                    <?php getItemHTML($item); ?>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <?php endif; ?>
            </div>
        </div>

        <?php include_once __DIR__ . '/inc/sidebar.php'; ?>
    </div>
</div>

<?php include_once __DIR__ . '/inc/footer.php'; ?>
