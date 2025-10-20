<?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
setlocale(LC_ALL, 'en_US.UTF-8');

include_once __DIR__ . '/config.php';
include_once __DIR__ . '/helper.php';
include_once '../vendor/autoload.php';

$mdParser = new Parsedown();
$mdParser->setMarkupEscaped(true);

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
$examples = array();

if ($config['collection-type'] == 'csv' || $config['collection-type'] == 'database') {
    $introLinks = $config['introLinks'];
    $itemLinks = $config['itemLinks'];
    $requestLinks = $config['requestLinks'];
    setAllLinks();

    if (!empty($itemLinks['authentication'])) {
        $collectionAuth = file_get_contents('../collections/' . $config['collection-authentication']);
        $collectionAuth = json_decode($collectionAuth);
    }
} else {
    $collection = file_get_contents('../collections/' . $config['collection-json']);
    $collection = json_decode($collection);

    if (property_exists($collection, 'variable') && !empty($collection->variable)) {
        foreach ($collection->variable as $key => $variable) {
            $variableKey = $variable->key;
            $variableValue = $variable->value;

            $variables[$variableKey] = $variableValue;
        }
    }
}

if (!empty($_REQUEST['language'])) {
	foreach ($_REQUEST as $key => $value) {
		$$key = $value;
	}

	if ($config['collection-type'] == 'database') {
		$batch_id = 0;
        $mysqli = get_mysqli();
        $queryBatchId = "SELECT max(batch_id) AS batch_id_max FROM mastersheet";

        if ($resBatchId = $mysqli->query($queryBatchId)) {
            while($row = $resBatchId->fetch_object()) {
                $batch_id = intval($row->batch_id_max);
                break;
            }

            $resBatchId->close();
        }

        $queryDbData = "SELECT * FROM mastersheet WHERE batch_id = " . $batch_id . " AND status = 'active' ORDER BY countryname, source";

        if ($resDbData = $mysqli->query($queryDbData)) {
        	// if (!empty($collectionAuth)) {
        	// 	getItemHTML($collectionAuth, '', true);
        	// }

			while ($rowDbData = $resDbData->fetch_assoc()) {
	            getItemJsonFromCSV($rowDbData);
	        }

	        $resDbData->close();
	    }
	} else if ($config['collection-type'] == 'csv') {
		$csv = false;
        $csvDir = '../csv';

        if (is_dir($csvDir)) {
            $csvFiles = scandir($csvDir, 1);
            $csv = fopen($csvDir . '/' . $csvFiles[0], 'r');
        }

        if (!empty($csv)) {
			if (!empty($collectionAuth)) {
				getItemJson($collectionAuth, '', true);
			}

			$cntCsv = 0;

	        while (false !== ($item = fgetcsv($csv, 0, chr(9)))) {
	            $cntCsv++;

	            if ($cntCsv == 1) {
	                continue;
	            }

	            getItemJsonFromCSV($item);
	        }

	        fclose($csv);
	    }
	} else {
		if (property_exists($collection, 'item') && !empty($collection->item)) {
			foreach ($collection->item as $item) {
				getItemJson($item);
			}
		}
	}

    header('content-type: application/json; charset=utf-8');
    echo json_encode(convert_to_utf8_recursively($examples));
    exit();
}
