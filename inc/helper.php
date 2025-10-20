<?php
$mysqli = false;

function get_mysqli() {
	global $config, $mysqli;

	if (empty($mysqli)) {
		$mysqli = new mysqli($config['collection-db-host'], $config['collection-db-user'], $config['collection-db-pass'], $config['collection-db-name'], $config['collection-db-port']);
	}

	return $mysqli;
}

function convert_to_utf8_recursively($data) {
	if (is_string($data)) {
		return utf8_encode($data);
		// return iconv(iconv_get_encoding($data), 'UTF-8//IGNORE', $data);
	} elseif (is_array($data)) {
		$ret = array();
		foreach ($data as $i => $d) $ret[ $i ] = convert_to_utf8_recursively($d);
		return $ret;
	} elseif (is_object($data)) {
		foreach ($data as $i => $d) $data->$i = convert_to_utf8_recursively($d);
		return $data;
	} else {
		return $data;
	}
}

/**
 * getItemHTMLFromCSV [display item HTML, read from CSV]
 * @param  array $item 		[item array]
 * @return void
 */
function getItemHTMLFromCSV($item) {
	global $config, $mdParser, $allLinks, $itemLinks, $requestLinks, $countrycode_old, $linkIdLast;

	foreach ($config['csv-fields'] as $key => $value) {
		$$value = (isset($item[$value])) ? $item[$value] : '';
	}

    // Country Tagline
    $countryTagline = '(' . $countrycode . $source . ') ' . $updatedsourceofdata;

    // Country Flag URL
    $countryFlagURL = str_replace('{countrycode}', strtolower($countrycode), $config['url']['countryFlagURL']);

	// Item Link
    $itemLinkLabel = $countryname;
    $itemLinkId = strtoupper(trim(str_replace(array(' ', '_'), '-', $countrycode . $source), '-'));
    $itemLinkId = getUniqueLinkId($itemLinkId);
    $requestLinkId = $itemLinkId;

    if ($countrycode != $countrycode_old) {
	    $itemLinks[$itemLinkId]['label'] = $itemLinkLabel;
	    $itemLinks[$itemLinkId]['type'] = 'folder';
	    $itemLinks[$itemLinkId]['method'] = '';
	    // $allLinks[$itemLinkId] = $itemLinkLabel;
    } else {
    	$itemLinkId = $linkIdLast;
    }

	// Request Link
    $requestLinkLabel = $config['url'][$config['environment']];
    $requestLinkLabelNew = $updatedsourceofdata;

	$requestLinks[$itemLinkId][$requestLinkId]['label'] = $requestLinkLabelNew;
	$requestLinks[$itemLinkId][$requestLinkId]['method'] = 'POST';
	$allLinks[$requestLinkId] = $requestLinkLabelNew;

    // Request Description
    $itemRequestDescription = '<p>'. $updatedtypeofdata . '</p>';

    $requiredFields = (strtolower(trim($first_name)) == 'm') ? '<li>first_name</li>' : '';
    $requiredFields .= (strtolower(trim($middle_name)) == 'm') ? '<li>middle_name</li>' : '';
    $requiredFields .= (strtolower(trim($last_name)) == 'm') ? '<li>last_name</li>' : '';
    $requiredFields .= (strtolower(trim($dob)) == 'm') ? '<li>dob</li>' : '';
    $requiredFields .= (strtolower(trim($yob)) == 'm') ? '<li>yob</li>' : '';
    $requiredFields .= (strtolower(trim($age)) == 'm') ? '<li>age</li>' : '';
    $requiredFields .= (strtolower(trim($gender)) == 'm') ? '<li>gender</li>' : '';
    $requiredFields .= (strtolower(trim($address)) == 'm') ? '<li>address</li>' : '';
    $requiredFields .= (strtolower(trim($address1)) == 'm') ? '<li>address1</li>' : '';
    $requiredFields .= (strtolower(trim($address2)) == 'm') ? '<li>address2</li>' : '';
    $requiredFields .= (strtolower(trim($city)) == 'm') ? '<li>city</li>' : '';
    $requiredFields .= (strtolower(trim($state)) == 'm') ? '<li>state</li>' : '';
    $requiredFields .= (strtolower(trim($zip)) == 'm') ? '<li>zip</li>' : '';
    $requiredFields .= (strtolower(trim($phone)) == 'm') ? '<li>phone</li>' : '';
    $requiredFields .= (strtolower(trim($email)) == 'm') ? '<li>email</li>' : '';
    $requiredFields .= (strtolower(trim($id_num)) == 'm') ? '<li>id_num</li>' : '';
	$requiredFields .= (strtolower(trim($marital_status)) == 'm') ? '<li>marital_status</li>' : '';
    $requiredFields .= (strtolower(trim($id_num)) == 'm' && !empty(trim($id_type))) ? '<li>id_type: ' . $id_type . '</li>' : '';
    $requiredFields .= (strtolower(trim($request_id)) == 'm') ? '<li>request_id</li>' : '';

    if (!empty($requiredFields)) {
        $itemRequestDescription .= '<br /><p>The required fields to perform a match are:</p>';
    	$itemRequestDescription .= '<ul>' . $requiredFields . '</ul>';
    }

    if (!empty($countrycode) && !empty($updatedsourceofdata) && !empty($notes)) {
        $itemRequestDescription .= '<p><strong>Notes: </strong><br />' . $notes . '</p>';
    }

    $attributes = (strtolower(trim($first_name)) == 'o') ? '<li>first_name</li>' : '';
    $attributes .= (strtolower(trim($middle_name)) == 'o') ? '<li>middle_name</li>' : '';
    $attributes .= (strtolower(trim($last_name)) == 'o') ? '<li>last_name</li>' : '';
    $attributes .= (strtolower(trim($dob)) == 'o') ? '<li>dob</li>' : '';
    $attributes .= (strtolower(trim($yob)) == 'o') ? '<li>yob</li>' : '';
    $attributes .= (strtolower(trim($age)) == 'o') ? '<li>age</li>' : '';
    $attributes .= (strtolower(trim($gender)) == 'o') ? '<li>gender</li>' : '';
    $attributes .= (strtolower(trim($address)) == 'o') ? '<li>address</li>' : '';
    $attributes .= (strtolower(trim($address1)) == 'o') ? '<li>address1</li>' : '';
    $attributes .= (strtolower(trim($address2)) == 'o') ? '<li>address2</li>' : '';
    $attributes .= (strtolower(trim($city)) == 'o') ? '<li>city</li>' : '';
    $attributes .= (strtolower(trim($state)) == 'o') ? '<li>state</li>' : '';
    $attributes .= (strtolower(trim($zip)) == 'o') ? '<li>zip</li>' : '';
    $attributes .= (strtolower(trim($phone)) == 'o') ? '<li>phone</li>' : '';
    $attributes .= (strtolower(trim($email)) == 'o') ? '<li>email</li>' : '';
    $attributes .= (strtolower(trim($id_num)) == 'o') ? '<li>id_num</li>' : '';
    $attributes .= (strtolower(trim($id_num)) == 'o' && !empty(trim($id_type))) ? '<li>id_type: ' . $id_type . '</li>' : '';
    $attributes .= (strtolower(trim($marital_status)) == 'o') ? '<li>marital_status</li>' : '';
	$attributes .= (strtolower(trim($request_id)) == 'o') ? '<li>request_id</li>' : '';

    if (!empty($attributes)) {
        $itemRequestDescription .= '<br /><p>Other fields you are able to match against are:</p>';
    	$itemRequestDescription .= '<ul>' . $attributes . '</ul>';
    }

    $itemRequestDescription .= '<br /><p>This API can be tested in the Sandbox by using the following dummy data:</p>';
    ?>
    <div class="row row-no-padding row-eq-height collection-item" id="<?php echo $requestLinkId; ?>">
        <div class="col-md-6 col-xs-12 section">
            <div class="api-information">
            	<?php if (!empty($itemLinkLabel)) : ?>
        		<div class="flex flex-wrap align-center">
	            	<div class="country-flag">
	            		<img src="<?php echo $countryFlagURL; ?>" alt="<?php echo convert_to_utf8_recursively($itemLinkLabel); ?>" />
	            	</div>
	                <div class="folder-name">
	                    <p><?php echo $itemLinkLabel; ?></p>
	                    <span class="tagline"><?php echo $countryTagline; ?></span>
	                </div>
	            </div>
                <?php endif; ?>

                <?php if (!empty($requestLinkLabel)) : ?>
                <div class="heading">
                    <div class="name">
                        <span class="POST method" title="POST">POST</span>
                        <span class="request-label"><?php echo convert_to_utf8_recursively($requestLinkLabel); ?></span>
                    </div>
                </div>
                <?php endif; ?>

                <?php if (!empty($itemRequestDescription)) : ?>
                <div class="description request-description">
                    <?php echo convert_to_utf8_recursively($itemRequestDescription); ?>
                </div>
                <?php endif; ?>

                <?php getRequestBodyCsv($sample); ?>
            </div>
        </div>
        <div class="col-md-6 col-xs-12 examples folder-examples">
        	<?php echo getExamplesFromCsv($item, $requestLinkId); ?>
        </div>
    </div>

	<?php
    // Last line
	$countrycode_old = $countrycode;
	$linkIdLast = $itemLinkId;
}

function setAllLinks() {
	global $allLinks, $introLinks, $itemLinks, $requestLinks;
	$allLinks = array_merge($allLinks, $introLinks);
}

function getRequestBodyCsv($sample) {
	if (!empty($sample)) {
		?>
		<div class="raw-body code-snippet">
	        <pre class="body-block is-snippet-wrapper language-javascript" data-title="BODY Raw"><code class="body-block is-highlighted language-javascript"><?php echo "\n" . convert_to_utf8_recursively(str_replace(';', "\n", $sample)) . "\n\n"; ?></code></pre>
	    </div>
	    <?php
	}
}

/**
 * getItemHTML [display item HTML]
 * @param  object $item 		[item object]
 * @param  string $itemLinkId	[item's HTML id attribute]
 * @return void
 */
function getItemHTML($item, $itemLinkId = '', $isAuthStatic = false) {
	global $config, $mdParser, $allLinks, $itemLinks, $requestLinks;

	if (property_exists($item, 'item') && !empty($item->item)) {
		// Item Link
	    $itemLinkLabel = $item->name;
	    $itemLinkId = strtolower(trim(str_replace(array(' ', '_'), '-', $item->name), '-'));
	    $itemLinkId = getUniqueLinkId($itemLinkId);

	    $itemLinks[$itemLinkId]['label'] = $itemLinkLabel;
	    $itemLinks[$itemLinkId]['type'] = 'folder';
	    $itemLinks[$itemLinkId]['method'] = '';
	    $allLinks[$itemLinkId] = $itemLinkLabel;

	    // Item Description
        $itemDescription = '';

        if (property_exists($item, 'description') && !empty($item->description)) {
            $itemDescription = replaceVariables($mdParser->text($item->description));
        }
	    ?>

		<div class="row row-no-padding row-eq-height collection-item" id="<?php echo $itemLinkId; ?>">
	        <div class="col-md-6 col-xs-12 section">
	            <div class="api-information">
	                <?php if (!empty($itemLinkLabel)) : ?>
	                <div class="folder-name">
	                    <p><?php echo $itemLinkLabel; ?></p>
	                </div>
	                <?php endif; ?>

	                <?php if (!empty($itemDescription)) : ?>
	                <div class="folder-description">
	                    <?php echo convert_to_utf8_recursively($itemDescription); ?>
	                </div>
	                <?php endif; ?>
	            </div>
	        </div>
	        <div class="col-md-6 col-xs-12 examples">&nbsp;</div>
	    </div>
	    <?php

	    foreach ($item->item as $value) {
	    	getItemHTML($value, $itemLinkId, $isAuthStatic);
	    }
	} elseif (property_exists($item, 'request') && !empty($item->request)) {
		// Request Link
	    $requestLinkLabel = $item->name;
	    $requestLinkId = strtolower(trim(str_replace(array(' ', '_'), '-', $item->name), '-'));
	    $requestLinkId = getUniqueLinkId($requestLinkId);

	    if (!empty($itemLinkId)) {
	    	$requestLinks[$itemLinkId][$requestLinkId]['label'] = $requestLinkLabel;
	    	$requestLinks[$itemLinkId][$requestLinkId]['method'] = $item->request->method;
	    	$allLinks[$requestLinkId] = $requestLinkLabel;
	    } else {
	    	$itemLinks[$requestLinkId]['label'] = $requestLinkLabel;
	    	$itemLinks[$requestLinkId]['type'] = 'request';
	    	$itemLinks[$requestLinkId]['method'] = $item->request->method;
	    	$allLinks[$requestLinkId] = $requestLinkLabel;
	    }

	    // Request Description
        $itemRequestDescription = '';

        if (property_exists($item->request, 'description') && !empty($item->request->description)) {
            $itemRequestDescription = replaceVariables($mdParser->text($item->request->description));
        }

        // Request URL
        $itemRequestURL = '';

        if (property_exists($item->request, 'url') && property_exists($item->request->url, 'raw') && !empty($item->request->url->raw)) {
            $itemRequestURL = replaceVariables($item->request->url->raw);
        }
	    ?>

		<div class="row row-no-padding row-eq-height collection-item" id="<?php echo $requestLinkId; ?>">
	        <div class="col-md-6 col-xs-12 section">
	            <div class="api-information">
                    <?php if (!empty($requestLinkLabel)) : ?>
                    <div class="heading">
                        <div class="name">
                            <?php if (property_exists($item->request, 'method') && !empty($item->request->method)) : ?>
                            <span class="<?php echo $item->request->method; ?> method" title="<?php echo $item->request->method; ?>"><?php echo $item->request->method; ?></span>
                            <?php endif; ?>

                            <span class="request-label"><?php echo ($isAuthStatic === true) ? $config['url'][$config['environment'] . '-auth'] : convert_to_utf8_recursively($requestLinkLabel); ?></span>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($itemRequestURL)) : ?>
                    <div class="url">
                        <?php echo $itemRequestURL; ?>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($itemRequestDescription)) : ?>
                    <div class="description request-description">
                        <?php echo convert_to_utf8_recursively($itemRequestDescription); ?>
                    </div>
                    <?php endif; ?>

                    <?php
                    echo getRequestQueryParams($item);
                    echo getRequestPathVariables($item);
                    echo getRequestHeaders($item);
                    echo getRequestBody($item);
                    ?>
	            </div>
	        </div>
	        <div class="col-md-6 col-xs-12 examples folder-examples">
	        	<?php echo getExamples($item, $requestLinkId, $isAuthStatic); ?>
	        </div>
	    </div>
	    <?php
	}
}

/**
 * getExamples [display examples HTML]
 * @param  object $item [item object]
 * @param  string $requestLinkId [request Link HTML Id]
 * @return void
 */
function getExamples($item, $requestLinkId, $isAuthStatic = false) {
	global $mdParser, $config;
	$responseCnt = count($item->response);
	$responseFinal = array();

	foreach ($item->response as $key => $response) {
		$responseFinal[$key] = json_decode(json_encode($response), true);

		// Request dataId for HTML id reference
		$responseFinal[$key]['dataId'] = $requestLinkId . 'res_' . $key;

		// Request URL
        $responseFinal[$key]['requestURL'] = '';

        if (property_exists($response->originalRequest, 'url') && property_exists($response->originalRequest->url, 'raw') && !empty($response->originalRequest->url->raw)) {
            $responseFinal[$key]['requestURL'] = replaceVariables($response->originalRequest->url->raw);
        }

        if (empty($responseFinal[$key]['requestURL']) && $isAuthStatic === true) {
        	$responseFinal[$key]['requestURL'] = $config['url'][$config['environment'] . '-auth'];
        }

        // Request method
        $responseFinal[$key]['requestMethod'] = $response->originalRequest->method;

        // Request Additional Data
       	$responseFinal[$key]['requestAdditionalData'] = '';

    	foreach ($response->originalRequest->header as $header) {
    		$responseFinal[$key]['requestAdditionalData'] .= " <span class=\"token operator\">\</span>\n<span class=\"token operator\">-</span>H <span class=\"token string\">'" . $header->key . ": " . $header->value . "'</span>";
    	}

        if (strtoupper($responseFinal[$key]['requestMethod']) != 'GET') {
        	$requestBodyMode = $response->originalRequest->body->mode;

        	if ($requestBodyMode == 'raw') {
        		$responseFinal[$key]['requestAdditionalData'] .= " <span class=\"token operator\">\</span>\n<span class=\"token operator\">--</span>data-raw <span class=\"token string\">'" . $response->originalRequest->body->raw . "'</span>";
        	} elseif ($requestBodyMode == 'urlencoded' || $requestBodyMode == 'formdata') {
        		foreach ($response->originalRequest->body->$requestBodyMode as $bodyData) {
        			$responseFinal[$key]['requestAdditionalData'] .= " <span class=\"token operator\">\</span>\n<span class=\"token operator\">-</span>d <span class=\"token string\">'" . $bodyData->key . "=" . $bodyData->value . "'</span>";
        		}
        	}
        }
	}
	?>

	<div class="example-request">
		<div class="example-request__header">
			<div class="example-request__title"><?php echo $config['requestTitle']; ?></div>
			<div class="example-request__selector">
				<?php if ($responseCnt > 1) : ?>
				<div class="dropdown example-name example-name-dropdown">
					<div class="dropdown-toggle truncate" id="<?php echo $requestLinkId; ?>_dropdown" title="<?php echo $responseFinal[0]['name']; ?>" data-toggle="dropdown" aria-expanded="false">
				    	<span class="example-name__label"><?php echo convert_to_utf8_recursively($responseFinal[0]['name']); ?></span>
				    	<span class="caret"></span>
				    </div>
				    <ul class="dropdown-menu dropdown-menu-right" aria-labelledby="<?php echo $requestLinkId; ?>_dropdown">
				    	<?php foreach ($responseFinal as $key => $response) : ?>
				    	<li class="truncate" data-request-info="<?php echo $response['dataId']; ?>" data-request-name="<?php echo $requestLinkId; ?>"><?php echo $response['name']; ?></li>
						<?php endforeach; ?>
				    </ul>
				</div>
				<?php elseif ($responseCnt == 1) : ?>
				<div class="example-name truncate" title="<?php echo $responseFinal[0]['name']; ?>">
					<?php echo $responseFinal[0]['name']; ?>
				</div>
				<?php endif; ?>
			</div>
		</div>
		<div class="example-request__snippet">
			<div class="request code-snippet">
				<?php foreach ($responseFinal as $key => $response) : ?>
				<div class="formatted-requests <?php echo ($key == 0) ? 'is-default' : ''; ?>" data-lang="curl" data-id="<?php echo $response['dataId']; ?>" data-parent-id="<?php echo $requestLinkId; ?>">
					<pre class="click-to-expand-wrapper is-snippet-wrapper is-expandable language-javascript" data-title="<?php echo $config['requestTitle']; ?>" data-content-type="example-request" data-id="<?php echo $response['dataId']; ?>" data-clipboard-target="#curl_<?php echo $response['dataId']; ?>" data-before-copy="<?php echo $config['textBeforeCopy']; ?>" data-after-copy="<?php echo $config['textAfterCopy']; ?>"><code class=" is-highlighted language-javascript" id="curl_<?php echo $response['dataId']; ?>">curl <span class="token operator">-</span>X <?php echo $response['requestMethod']; ?><?php echo $response['requestAdditionalData']; ?><?php echo " <span class=\"token operator\">\</span>\n"; ?><span class="token string">'<?php echo $response['requestURL']; ?>'</span></code></pre>

					<!-- Button over the expand overlay -->
					<button class="btn btn-sm pull-right copy-snippet" data-content-type="example-request" data-id="<?php echo $response['dataId']; ?>" data-before-copy="<?php echo $config['textBeforeCopy']; ?>" data-after-copy="<?php echo $config['textAfterCopy']; ?>"></button>
				</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>

	<?php foreach ($responseFinal as $key => $response) : ?>
	<div class="example-response <?php echo ($key == 0) ? 'is-default' : ''; ?>" data-id="<?php echo $response['dataId']; ?>" data-parent-id="<?php echo $requestLinkId; ?>">
		<div class="example-response__header">
			<div class="example-response__title"><?php echo $config['responseTitle']; ?></div>
			<div class="example-response__status">
				<div class="response-status truncate" title="<?php echo $response['code'] . ' ' . $response['status']; ?>"><?php echo $response['code'] . ' ' . $response['status']; ?></div>
			</div>
		</div>
		<div class="example-response__tabs">
			<ul role="tablist">
				<li role="presentation" class="active">
					<a data-target="#<?php echo $response['dataId']; ?>-body" aria-controls="<?php echo $response['dataId']; ?>-body" role="tab" data-toggle="tab">Body</a>
				</li>
				<li role="presentation">
					<a data-target="#<?php echo $response['dataId']; ?>-headers" aria-controls="<?php echo $response['dataId']; ?>-headers" role="tab" data-toggle="tab">Headers<span class="example-response-tabs__count">(<?php echo count($response['header']); ?>)</span></a>
				</li>
			</ul>
		</div>
		<div class="example-response__content tab-content">
			<div class="example-response__body tab-pane active" role="tabpanel" id="<?php echo $response['dataId']; ?>-body">
				<div class="example-response-body code-snippet">
					<pre class="click-to-expand-wrapper is-snippet-wrapper is-example is-expandable  language-javascript" data-id="<?php echo $response['dataId']; ?>" data-lang="<?php echo $response['_postman_previewlanguage']; ?>" data-content-type="example-response" data-title="<?php echo $config['responseTitle']; ?>"><code class=" is-highlighted language-javascript"><?php echo replaceVariables(beautifyJson($mdParser->text($response['body']), true)); ?></code></pre>
				</div>
			</div>
			<div class="example-response__headers tab-pane" role="tabpanel" id="<?php echo $response['dataId']; ?>-headers">
				<div class="example-response-headers">
					<?php
					$headers = '';

					foreach ($response['header'] as $header) {
						$headers .= "\n" . '<span class="token kvpair"><span class="token key">' . $header['key'] . ': </span>' . $header['value'] . '</span>';
					}
					?>

					<pre class="click-to-expand-wrapper is-snippet-wrapper is-example-headers is-expandable" data-id="<?php echo $response['dataId']; ?>" data-content-type="example-response-headers" data-title="<?php echo $config['responseTitle']; ?> Headers"><code class="language-pmresponseheaders example-response-headers"><?php echo $headers; ?></code></pre>
				</div>
			</div>
		</div>
	</div>
	<?php endforeach; ?>
	<?php
}

function getExamplesFromCsv($item, $requestLinkId) {
	global $mdParser, $config;
	$sampleResponse = array();

	if (!empty($item['sample_response'])) {
		$sampleResponse['body'] = '```' . "\n" . str_replace(array('{n}'), array("\n"), $item['sample_response']); // Sample Response - to get sample response, first fire request in postman, then copy the pretify json response to sublime and replace "new line" with "{n}", then copy that response to CSV file's "Sample Response" column to appropriate source line.
	}

	$key = 0;
	$response = $sampleResponse;
	$response['dataId'] = $requestLinkId . 'res_' . $key;
	$response['status'] = 'OK';
	$response['code'] = 200;
	$response['header'] = array(
		array(
			'key' => 'Content-Type',
			'value' => 'application/json; charset=utf-8'
		)
	);
	?>

	<?php if (!empty($item['sample'])) : ?>
	<div class="example-request">
		<div class="example-request__header">
			<div class="example-request__title"><?php echo $config['requestTitle']; ?></div>
			<div class="example-request__selector">
				<div class="example-name truncate" title="<?php echo $config['requestTitle']; ?>">
					<?php echo $config['requestTitle']; ?>
				</div>
			</div>
		</div>
		<div class="example-request__snippet">
			<div class="request code-snippet">
				<div class="formatted-requests is-default" data-lang="curl" data-id="<?php echo $response['dataId']; ?>" data-parent-id="<?php echo $requestLinkId; ?>">
					<pre class="click-to-expand-wrapper is-snippet-wrapper is-expandable language-javascript" data-title="<?php echo $config['requestTitle']; ?>" data-content-type="example-request" data-id="<?php echo $response['dataId']; ?>" data-clipboard-target="#curl_<?php echo $response['dataId']; ?>" data-before-copy="<?php echo $config['textBeforeCopy']; ?>" data-after-copy="<?php echo $config['textAfterCopy']; ?>"><code class=" is-highlighted language-javascript" id="curl_<?php echo $response['dataId']; ?>"></code></pre>

					<!-- Button over the expand overlay -->
					<button class="btn btn-sm pull-right copy-snippet" data-content-type="example-request" data-id="<?php echo $response['dataId']; ?>" data-before-copy="<?php echo $config['textBeforeCopy']; ?>" data-after-copy="<?php echo $config['textAfterCopy']; ?>"></button>
				</div>
			</div>
		</div>
	</div>
	<?php endif; ?>

	<?php if (!empty($item['sample_response'])) : ?>
	<div class="example-response is-default" data-id="<?php echo $response['dataId']; ?>" data-parent-id="<?php echo $requestLinkId; ?>">
		<div class="example-response__header">
			<div class="example-response__title"><?php echo $config['responseTitle']; ?></div>
			<div class="example-response__status">
				<div class="response-status truncate" title="<?php echo $response['code'] . ' ' . $response['status']; ?>"><?php echo $response['code'] . ' ' . $response['status']; ?></div>
			</div>
		</div>
		<div class="example-response__tabs">
			<ul role="tablist">
				<li role="presentation" class="active">
					<a data-target="#<?php echo $response['dataId']; ?>-body" aria-controls="<?php echo $response['dataId']; ?>-body" role="tab" data-toggle="tab">Body</a>
				</li>
				<li role="presentation">
					<a data-target="#<?php echo $response['dataId']; ?>-headers" aria-controls="<?php echo $response['dataId']; ?>-headers" role="tab" data-toggle="tab">Headers<span class="example-response-tabs__count">(<?php echo count($response['header']); ?>)</span></a>
				</li>
			</ul>
		</div>
		<div class="example-response__content tab-content">
			<div class="example-response__body tab-pane active" role="tabpanel" id="<?php echo $response['dataId']; ?>-body">
				<div class="example-response-body code-snippet">
					<pre class="click-to-expand-wrapper is-snippet-wrapper is-example is-expandable  language-javascript" data-id="<?php echo $response['dataId']; ?>" data-lang="json" data-content-type="example-response" data-title="<?php echo $config['responseTitle']; ?>"><code class=" is-highlighted language-javascript"><?php echo replaceVariables(beautifyJson($mdParser->text($response['body']))); ?></code></pre>
				</div>
			</div>
			<div class="example-response__headers tab-pane" role="tabpanel" id="<?php echo $response['dataId']; ?>-headers">
				<div class="example-response-headers">
					<?php
					$headers = '';

					foreach ($response['header'] as $header) {
						$headers .= "\n" . '<span class="token kvpair"><span class="token key">' . $header['key'] . ': </span>' . $header['value'] . '</span>';
					}
					?>

					<pre class="click-to-expand-wrapper is-snippet-wrapper is-example-headers is-expandable" data-id="<?php echo $response['dataId']; ?>" data-content-type="example-response-headers" data-title="<?php echo $config['responseTitle']; ?> Headers"><code class="language-pmresponseheaders example-response-headers"><?php echo $headers; ?></code></pre>
				</div>
			</div>
		</div>
	</div>
	<?php endif; ?>
	<?php
}

/**
 * getUniqueLinkId [check linkId is exists and if exists, then append counter to linkId]
 * @param  string $linkId [linkId to be displays as html id attribute and link to the same]
 * @return string         [unique linkId]
 */
function getUniqueLinkId($linkId) {
	global $allLinks;
	$linkId = preg_replace('/[^A-Za-z0-9]/', '', $linkId);

	if (is_array($allLinks) && array_key_exists($linkId, $allLinks)) {
		$cnt = 1;

		while (array_key_exists($linkId . $cnt, $allLinks)) {
			$cnt++;
		}

		$linkId = $linkId . $cnt;
	}

    return $linkId;
}

/**
 * replaceVariables [Replace collection variable values]
 * @param  string $data [string to be replaced]
 * @return string       [string replaced with collection variable values]
 */
function replaceVariables($data) {
	global $variables;

	if (is_array($variables)) {
		foreach ($variables as $variableKey => $variableValue) {
	        $data = str_replace('{{' . $variableKey . '}}', $variableValue, $data);
	    }
	}

    return $data;
}

/**
 * beautifyJson [Beautify json data]
 * @param  string $json [json string]
 * @return string       [beautified json string]
 */
function beautifyJson($json, $ignoreDoubleCurlyBraces = false) {
	$strFinal = '';
	$tab = str_repeat("&nbsp;", 4);
	$nl = "\n";
	$cntCurly = 0;
	$str = str_split(trim($json));

	foreach ($str as $key => $value) {
		if (
			$ignoreDoubleCurlyBraces === true &&
			($value == '{' || $value == '}') &&
			($str[$key + 1] == $value || $str[$key - 1] == $value)
		) {
			$strFinal .= $value;
		} else if ($value == '{') {
			$cntCurly++;
			$strFinal .= '{' . $nl . str_repeat($tab, $cntCurly);
		} else if ($value == '}') {
			$cntCurly--;
			$strFinal .= $nl . str_repeat($tab, $cntCurly) . '}';
		} else if ($value == ',') {
			$strFinal .= ',' . $nl . str_repeat($tab, $cntCurly);
		} else if ($value == ':' && ($str[$key - 1] == '"' || $str[$key - 1] == ';')) {
			$strFinal .= ': ';
		} else {
			$strFinal .= $value;
		}
	}

	return $strFinal;
}

/**
 * getRequestQueryParams [display request query parameters]
 * @param  object $item [item object]
 * @return void
 */
function getRequestQueryParams($item) {
	global $mdParser;

	if (property_exists($item->request, 'url') && property_exists($item->request->url, 'query') && !empty($item->request->url->query)) {
		?>
        <div class="query-params">
            <div class="heading">PARAMS</div>
            <hr />

            <?php foreach ($item->request->url->query as $requestQueryParam) : ?>
            <div class="param row">
                <?php if (property_exists($requestQueryParam, 'key') && !empty($requestQueryParam->key)) : ?>
                <div class="name col-md-3 col-xs-12">
                    <?php echo $requestQueryParam->key; ?>
                </div>
                <?php endif; ?>

                <?php if (property_exists($requestQueryParam, 'value') && !empty($requestQueryParam->value)) : ?>
                <div class="value col-md-9 col-xs-12">
                    <?php echo $requestQueryParam->value; ?>
                </div>
                <?php endif; ?>

                <?php if (property_exists($requestQueryParam, 'description') && !empty($requestQueryParam->description)) : ?>
                <div class="description col-md-9 col-xs-12">
                    <?php echo convert_to_utf8_recursively(replaceVariables($mdParser->text($requestQueryParam->description))); ?>
                </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
        <?php
    }
}

/**
 * getRequestPathVariables [display request path variables]
 * @param  object $item [item object]
 * @return void
 */
function getRequestPathVariables($item) {
	global $mdParser;

	if (property_exists($item->request, 'url') && property_exists($item->request->url, 'variable') && !empty($item->request->url->variable)) {
		?>
        <div class="path-variables">
            <div class="heading">PATH VARIABLES</div>
            <hr />

            <?php foreach ($item->request->url->variable as $requestPathVariable) : ?>
            <div class="param row">
                <?php if (property_exists($requestPathVariable, 'key') && !empty($requestPathVariable->key)) : ?>
                <div class="name col-md-3 col-xs-12">
                    <?php echo $requestPathVariable->key; ?>
                </div>
                <?php endif; ?>

                <?php if (property_exists($requestPathVariable, 'value') && !empty($requestPathVariable->value)) : ?>
                <div class="value col-md-9 col-xs-12">
                    <?php echo $requestPathVariable->value; ?>
                </div>
                <?php endif; ?>

                <?php if (property_exists($requestPathVariable, 'description') && !empty($requestPathVariable->description)) : ?>
                <div class="description col-md-9 col-xs-12">
                    <?php echo convert_to_utf8_recursively(replaceVariables($mdParser->text($requestPathVariable->description))); ?>
                </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
        <?php
    }
}

/**
 * getRequestHeaders [display request headers]
 * @param  object $item [item object]
 * @return void
 */
function getRequestHeaders($item) {
	global $mdParser;

	if (property_exists($item->request, 'header') && !empty($item->request->header)) {
		?>
        <div class="headers">
            <div class="heading">HEADERS</div>
            <hr />

            <?php foreach ($item->request->header as $requestHeader) : ?>
            <div class="param row">
                <?php if (property_exists($requestHeader, 'key') && !empty($requestHeader->key)) : ?>
                <div class="name col-md-3 col-xs-12">
                    <?php echo $requestHeader->key; ?>
                </div>
                <?php endif; ?>

                <?php if (property_exists($requestHeader, 'value') && !empty($requestHeader->value)) : ?>
                <div class="value col-md-9 col-xs-12">
                    <?php echo $requestHeader->value; ?>
                </div>
                <?php endif; ?>

                <?php if (property_exists($requestHeader, 'description') && !empty($requestHeader->description)) : ?>
                <div class="description col-md-9 col-xs-12">
                    <?php echo convert_to_utf8_recursively(replaceVariables($mdParser->text($requestHeader->description))); ?>
                </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
        <?php
    }
}

/**
 * getRequestBody [display request body]
 * @param  object $item [item object]
 * @return void
 */
function getRequestBody($item) {
	global $mdParser;

	if (property_exists($item->request, 'body') && !empty($item->request->body)) {
		$itemBodyMode = $item->request->body->mode;

		if ($itemBodyMode == 'raw') {
            $requestBody = replaceVariables($mdParser->text($item->request->body->raw));
            $requestBody = str_replace(array('    ', chr(9)), str_repeat('&nbsp;', 4), $requestBody);
        }
		?>

        <div class="request-body">
            <div class="body-heading">BODY <span class="body-type"><?php echo $itemBodyMode; ?></span></div>
            <hr />

            <?php if ($itemBodyMode == 'raw') : ?>
            <div class="raw-body code-snippet">
                <pre class="body-block click-to-expand-wrapper is-snippet-wrapper language-javascript" data-title="BODY Raw"><code class="body-block is-highlighted language-javascript"><?php echo $requestBody; ?></code></pre>
            </div>
            <?php elseif ($itemBodyMode == 'urlencoded' || $itemBodyMode == 'formdata') : ?>
            <?php foreach ($item->request->body->$itemBodyMode as $requestBody) : ?>
            <div class="param row">
                <?php if (property_exists($requestBody, 'key') && !empty($requestBody->key)) : ?>
                <div class="name col-md-3 col-xs-12">
                    <?php echo $requestBody->key; ?>
                </div>
                <?php endif; ?>

                <?php if (property_exists($requestBody, 'value') && !empty($requestBody->value)) : ?>
                <div class="value col-md-9 col-xs-12">
                    <?php echo $requestBody->value; ?>
                </div>
                <?php endif; ?>

                <?php if (property_exists($requestBody, 'description') && !empty($requestBody->description)) : ?>
                <div class="description col-md-9 col-xs-12">
                    <?php echo convert_to_utf8_recursively(replaceVariables($mdParser->text($requestBody->description))); ?>
                </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <?php
    }
}

function getItemJsonFromCSV($item, $itemLinkId = '') {
	global $config, $allLinks, $itemLinks, $requestLinks, $countrycode_old, $linkIdLast;

	foreach ($config['csv-fields'] as $key => $value) {
		$$value = (isset($item[$value])) ? $item[$value] : '';
	}

	// Item Link
    $itemLinkLabel = $countryname;
    $itemLinkId = strtoupper(trim(str_replace(array(' ', '_'), '-', $countrycode . $source), '-'));
    $itemLinkId = getUniqueLinkId($itemLinkId);
    $requestLinkId = $itemLinkId;

    if ($countrycode != $countrycode_old) {
	    $itemLinks[$itemLinkId]['label'] = $itemLinkLabel;
	    $itemLinks[$itemLinkId]['type'] = 'folder';
	    $itemLinks[$itemLinkId]['method'] = '';
	    // $allLinks[$itemLinkId] = $itemLinkLabel;
    } else {
    	$itemLinkId = $linkIdLast;
    }

	// Request Link
    $requestLinkLabel = $config['url'][$config['environment']];
    $requestLinkLabelNew = 'Source ' . $source;

	$requestLinks[$itemLinkId][$requestLinkId]['label'] = $requestLinkLabelNew;
	$requestLinks[$itemLinkId][$requestLinkId]['method'] = 'POST';
	$allLinks[$requestLinkId] = $requestLinkLabelNew;

	getExamplesJsonFromCsv($sample, $requestLinkId);

    // Last line
	$countrycode_old = $countrycode;
	$linkIdLast = $itemLinkId;
}

function getItemJson($item, $itemLinkId = '', $isAuthStatic = false) {
	global $allLinks, $itemLinks, $requestLinks;

	if (property_exists($item, 'item') && !empty($item->item)) {
		// Item Link
	    $itemLinkLabel = $item->name;
	    $itemLinkId = strtolower(trim(str_replace(array(' ', '_'), '-', $item->name), '-'));
	    $itemLinkId = getUniqueLinkId($itemLinkId);

	    $itemLinks[$itemLinkId]['label'] = $itemLinkLabel;
	    $itemLinks[$itemLinkId]['type'] = 'folder';
	    $itemLinks[$itemLinkId]['method'] = '';
	    $allLinks[$itemLinkId] = $itemLinkLabel;

	    foreach ($item->item as $value) {
	    	getItemJson($value, $itemLinkId, $isAuthStatic);
	    }
	} elseif (property_exists($item, 'request') && !empty($item->request)) {
		// Request Link
	    $requestLinkLabel = $item->name;
	    $requestLinkId = strtolower(trim(str_replace(array(' ', '_'), '-', $item->name), '-'));
	    $requestLinkId = getUniqueLinkId($requestLinkId);

	    if (!empty($itemLinkId)) {
	    	$requestLinks[$itemLinkId][$requestLinkId]['label'] = $requestLinkLabel;
	    	$requestLinks[$itemLinkId][$requestLinkId]['method'] = $item->request->method;
	    	$allLinks[$requestLinkId] = $requestLinkLabel;
	    } else {
	    	$itemLinks[$requestLinkId]['label'] = $requestLinkLabel;
	    	$itemLinks[$requestLinkId]['type'] = 'request';
	    	$itemLinks[$requestLinkId]['method'] = $item->request->method;
	    	$allLinks[$requestLinkId] = $requestLinkLabel;
	    }

	    getExamplesJson($item, $requestLinkId, $isAuthStatic);
	}
}

function getExamplesJsonFromCsv($sample, $requestLinkId) {
	global $examples, $config;
	$key = 0;
	$responseCnt = (!empty($sample)) ? 1 : 0;
	$responseFinal = array();

	if ($responseCnt > 0) {
		// Request dataId for HTML id reference
		$responseFinal['dataId'] = $requestLinkId . 'res_' . $key;

		// Request URL
	    $responseFinal['requestURL'] = $config['url'][$config['environment']];

	    // Request method
	    $responseFinal['requestMethod'] = 'POST';
	    $responseFinal['originalRequest']['header'] = array(
	    	array(
		    	'key' => 'Content-Type',
		    	'value' => 'application/x-www-form-urlencoded',
		    ),
	    	array(
		    	'key' => 'Authorization',
		    	'value' => 'Bearer Token',
		    ),
	    );
	    $responseFinal['originalRequest']['body']['mode'] = 'urlencoded';
	    $responseFinal['originalRequest']['body']['urlencoded'] = array();

	    if (!empty($sample)) {
		    $sample = explode(';', $sample);

		    foreach ($sample as $value) {
		    	$value = explode(':', $value);
		    	$responseFinal['originalRequest']['body']['urlencoded'][] = array(
		    		'key' => $value[0],
		    		'value' => $value[1],
		    	);
		    }
	    }

	    $examples[$responseFinal['dataId']] = getRequestCode($responseFinal);
	}
}

function getExamplesJson($item, $requestLinkId, $isAuthStatic = false) {
	global $config, $examples;
	$responseCnt = count($item->response);
	$responseFinal = array();

	foreach ($item->response as $key => $response) {
		$responseFinal = json_decode(json_encode($response), true);

		// Request dataId for HTML id reference
		$responseFinal['dataId'] = $requestLinkId . 'res_' . $key;

		// Request URL
        $responseFinal['requestURL'] = '';

        if (!empty($responseFinal['originalRequest']) && !empty($responseFinal['originalRequest']['url']) && !empty($responseFinal['originalRequest']['url']['raw'])) {
            $responseFinal['requestURL'] = replaceVariables($responseFinal['originalRequest']['url']['raw']);

            if (!empty($responseFinal['originalRequest']['url']['variable'])) {
            	foreach ($responseFinal['originalRequest']['url']['variable'] as $variable) {
            		$variable['value'] = /*(!empty($variable['value'])) ? $variable['value'] :*/ '';
					$responseFinal['requestURL'] = str_replace(':' . $variable['key'], $variable['value'], $responseFinal['requestURL']);
				}
            }
        }

        if (empty($responseFinal['requestURL']) && $isAuthStatic === true) {
        	$responseFinal['requestURL'] = $config['url'][$config['environment'] . '-auth'];
        }

        // Request method
        $responseFinal['requestMethod'] = $responseFinal['originalRequest']['method'];

        $examples[$responseFinal['dataId']] = getRequestCode($responseFinal);
	}
}

function getRequestCode($response) {
	global $language;
	$function = 'get' . str_replace(' ', '', ucwords(str_replace('-', ' ', strtolower($language)))) . 'Code';

	if (function_exists($function)) {
		return call_user_func($function, $response);
	} else {
		return '';
	}
}

function getCRestsharpCode($response) {
	$code = 'var client = new RestClient("' . $response['requestURL'] . '");' . "\n" . 'client.Timeout = -1;' . "\n" . 'var request = new RestRequest(Method.' . $response['requestMethod'] . ');';

	if (strtoupper($response['requestMethod']) != 'GET') {
    	$requestBodyMode = $response['originalRequest']['body']['mode'];

		foreach ($response['originalRequest']['header'] as $header) {
			$code .= "\n" . 'request.AddHeader("' . $header['key'] . '", "' . $header['value'] . '");';
		}

		if ($requestBodyMode == 'raw') {
    		$code .= "\n" . 'request.AddParameter("application/json", "' . $response['originalRequest']['body']['raw'] . '",  ParameterType.RequestBody);';
    	} elseif ($requestBodyMode == 'urlencoded' || $requestBodyMode == 'formdata') {
    		foreach ($response['originalRequest']['body'][$requestBodyMode] as $bodyData) {
				$code .= "\n" . 'request.AddParameter("' . $bodyData['key'] . '", "' . $bodyData['value'] . '");';
			}
		}
	}

	$code .= "\n" . 'IRestResponse response = client.Execute(request);' . "\n" . 'Console.WriteLine(response.Content);';

	return $code;
}

function getCurlCode($response) {
	$code = 'curl <span class="token operator">-</span>X ' . $response['requestMethod'];

	$requestAdditionalData = '';

	if (!empty($response['originalRequest']['header'])) {
    	foreach ($response['originalRequest']['header'] as $header) {
    		$requestAdditionalData .= " <span class=\"token operator\">\</span>\n<span class=\"token operator\">-</span>H <span class=\"token string\">'" . $header['key'] . ": " . $header['value'] . "'</span>";
    	}
	}

    if (strtoupper($response['requestMethod']) != 'GET') {
    	$requestBodyMode = $response['originalRequest']['body']['mode'];

    	if ($requestBodyMode == 'raw') {
    		$requestAdditionalData .= " <span class=\"token operator\">\</span>\n<span class=\"token operator\">--</span>data-raw <span class=\"token string\">'" . $response['originalRequest']['body']['raw'] . "'</span>";
    	} elseif ($requestBodyMode == 'urlencoded' || $requestBodyMode == 'formdata') {
    		if (!empty($response['originalRequest']['body'][$requestBodyMode])) {
	    		foreach ($response['originalRequest']['body'][$requestBodyMode] as $bodyData) {
	    			$requestAdditionalData .= " <span class=\"token operator\">\</span>\n<span class=\"token operator\">-</span>d <span class=\"token string\">'" . $bodyData['key'] . "=" . $bodyData['value'] . "'</span>";
	    		}
    		}
    	}
    }

	$code .= $requestAdditionalData . " <span class=\"token operator\">\</span>\n<span class=\"token string\">'" . $response['requestURL'] . "'</span>";

	return $code;
}

function getJavaOkhttpCode($response) {
	$code = 'OkHttpClient client = new OkHttpClient().newBuilder()' . "\n" . '  .build();';

	if (strtoupper($response['requestMethod']) != 'GET') {
    	$requestBodyMode = $response['originalRequest']['body']['mode'];
    	$headers = array();

		foreach ($response['originalRequest']['header'] as $header) {
			$headers[] = '.addHeader("' . $header['key'] . '", "' . $header['value'] . '")';

			if (strtolower(trim($header['key'])) == 'content-type') {
				$code .= "\n" . 'MediaType mediaType = MediaType.parse("' . $header['value'] . '");';
			}
		}

		if ($requestBodyMode == 'raw') {
    		$code .= "\n" . 'RequestBody body = RequestBody.create(mediaType, "' . $response['originalRequest']['body']['raw'] . '");';
    	} elseif ($requestBodyMode == 'urlencoded' || $requestBodyMode == 'formdata') {
    		foreach ($response['originalRequest']['body'][$requestBodyMode] as $bodyData) {
				$code .= "\n" . '  addParameter("' . $bodyData['key'] . '", "' . $bodyData['value'] . '")';
			}
		}

		$code .= "\n" . 'Request request = new Request.Builder()' . "\n" . '  .url("' . $response['requestURL'] . '")' . "\n" . '  .method("' . $response['requestMethod'] . '", body)';

		if (!empty($headers)) {
			$headers = "\n" . '  ' . implode("\n  ", $headers);
		} else {
			$headers = '';
		}

		$code .= $headers;
	} else {
		$code .= "\n" . 'Request request = new Request.Builder()' . "\n" . '  .url("' . $response['requestURL'] . '")' . "\n" . '  .method("' . $response['requestMethod'] . '", null)';
	}

	$code .= "\n" . '  .build();' . "\n" . 'Response response = client.newCall(request).execute();';

	return $code;
}

function getNodejsRequestCode($response) {
	$code = 'var request = require(\'request\');' . "\n" . 'var options = {' . "\n" . '  \'method\': \'' . $response['requestMethod'] . '\',' . "\n" . '  \'url\': \'' . $response['requestURL'] . '\',' . "\n" . '  \'headers\': {';

	if (strtoupper($response['requestMethod']) != 'GET') {
    	$requestBodyMode = $response['originalRequest']['body']['mode'];
    	$headers = array();
    	$body = '';

		foreach ($response['originalRequest']['header'] as $header) {
			$headers[] = '\'' . $header['key'] . '\': \'' . $header['value'] . '\'';
		}

		if ($requestBodyMode == 'raw') {
    		$body = ',' . "\n" . '  body: JSON.stringify(' . $response['originalRequest']['body']['raw'] . ')' . "\n";
    	} elseif ($requestBodyMode == 'urlencoded' || $requestBodyMode == 'formdata') {
    		$body .= ',' . "\n" . '  body: {';

    		foreach ($response['originalRequest']['body'][$requestBodyMode] as $bodyData) {
				$body .= "\n" . '    \'' . $bodyData['key'] . '\', \'' . $bodyData['value'] . '\',';
			}

			$body = trim($body, ',') . '}';
		}

		if (!empty($headers)) {
			$headers = "\n" . '    ' . implode(",\n    ", $headers) . "\n" . '  }';
		} else {
			$headers = '';
		}

		$code .= $headers . $body;
	} else {
		$code .= "\n" . '  }';
	}

	$code .= "\n" . '};' . "\n\n" . 'request(options, function (error, response) {' . "\n" . '  if (error) throw new Error(error);' . "\n" . '  console.log(response.body);' . "\n" . '});';

	return $code;
}

function getPhpCurlCode($response) {
	$code = '&lt;?php
$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => "' . $response['requestURL'] . '",
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => "",
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => "' . $response['requestMethod'] . '",';

	$headers = array();
	$requestAdditionalData = '';

    if (strtoupper($response['requestMethod']) != 'GET') {
    	$requestBodyMode = $response['originalRequest']['body']['mode'];

    	foreach ($response['originalRequest']['header'] as $header) {
    		$headers[] = '"' . $header['key'] . ': ' . $header['value'] . '"';
    	}

    	if ($requestBodyMode == 'raw') {
    		$requestAdditionalData .= $response['originalRequest']['body']['raw'];
    	} elseif ($requestBodyMode == 'urlencoded' || $requestBodyMode == 'formdata') {
    		$requestAdditionalData = array();

    		foreach ($response['originalRequest']['body'][$requestBodyMode] as $bodyData) {
    			$requestAdditionalData[] = $bodyData['key'] . '=' . $bodyData['value'];
    		}

    		$requestAdditionalData = implode('&' , $requestAdditionalData);
    	}

		$code .= "\n" . '  CURLOPT_POSTFIELDS => "' . $requestAdditionalData . '",';
    }

	if (!empty($headers)) {
		$headers = "\n" . '  CURLOPT_HTTPHEADER => array(' . "\n" . '    ' . implode(",\n    ", $headers) . "\n" . '  ),';
	} else {
		$headers = '';
	}

	$code .= $headers . "\n" . '));' . "\n\n" . '$response = curl_exec($curl);' . "\n\n" . 'curl_close($curl);' . "\n" . 'echo $response;' . "\n\n" . '';

	return $code;
}

function getPythonRequestsCode($response) {
	$code = 'import requests' . "\n\n" . 'url = "' . $response['requestURL'] . '"';

	$headers = '';
	$body = '';

    if (strtoupper($response['requestMethod']) != 'GET') {
    	$requestBodyMode = $response['originalRequest']['body']['mode'];

    	if (!empty($response['originalRequest']['header'])) {
    		$headers = array();

    		foreach ($response['originalRequest']['header'] as $header) {
	    		$headers[] = '\'' . $header['key'] . '\': \'' . $header['value'] . '\'';
	    	}
    	}

    	if ($requestBodyMode == 'raw') {
    		$body .= '"' . $response['originalRequest']['body']['raw'] . '"';
    	} elseif ($requestBodyMode == 'urlencoded' || $requestBodyMode == 'formdata') {
    		$body = array();

    		foreach ($response['originalRequest']['body'][$requestBodyMode] as $bodyData) {
    			$body[] = '\'' . $bodyData['key'] . '\': \'' . $bodyData['value'] . '\'';
    		}

			if (!empty($body)) {
				$body = "{\n" . '  ' . implode(",\n  ", $body) . "\n}";
			}
    	}

		if (!empty($headers)) {
			$headers = "{\n" . '  ' . implode(",\n  ", $headers) . "\n}";
		}
    }

    if (empty($headers)) {
    	$headers = '{}';
    }

    if (empty($body)) {
    	$body = '{}';
    }

    $code .= "\n\n" . 'payload = ' . $body . "\n\n" . 'headers = ' . $headers . "\n\n" . 'response = requests.request("' . $response['requestMethod'] . '", url, headers = headers, data = payload)' . "\n\n" . 'print(response.text.encode(\'utf8\'))' . "\n";

	return $code;
}
