<?php
$config = array(
	'title' => 'IDMERIT',
	'collection-type' => 'database',
	'collection-db-host' => '127.0.0.1',
	'collection-db-port' => '3306',
	'collection-db-user' => 'u5a7cz4zw26dh',
	'collection-db-pass' => '9wzh4dd99q7z',
	'collection-db-name' => 'dbksxbam2wy4c7',
	// 'collection-db-host' => 'idmver-db-prod-mdb.czi2clqxemk5.eu-west-1.rds.amazonaws.com',
	// 'collection-db-port' => '13066',
	// 'collection-db-user' => 'idmverprod',
	// 'collection-db-pass' => 'p9punVfQVsXMLLV3eWa5UQSBGPfGLN5HCRhPMM3',
	// 'collection-db-name' => 'idmvprod',
	'collection-json' => 'all-country.postman_collection.json',
	// 'collection-json' => 'simplekart.postman_collection.json',
	'collection-csv' => 'masterdata.csv',
	'collection-authentication' => 'authentication.json',
	'collection-title' => 'IDMverify',
	// 'title-sidebar' => 'IDMERIT RESTFUL API',
	'requestTitle' => 'Request',
	'responseTitle' => 'Response',
	'textBeforeCopy' => 'Copy to Clipboard',
	'textAfterCopy' => 'Copied',
	'environment' => 'sandbox',
	'url' => array(
		'local' => '{{API_URL}}',
		'sandbox' => '{{API_URL}}',
		'production' => '',
		'local-auth' => '{{API_URL}}',
		'sandbox-auth' => '{{API_URL}}',
		'production-auth' => '',
		'countryFlagURL' => './images/flags/{countrycode}.png',
	),
	'introLinks' => array(
		'getting-started' => 'Getting Started',
		// 'terms' => 'Terms of access',
		'codes' => 'HTTP/Error codes'
	),
	'itemLinks' => array(
		'authentication' => array(
			'type' => 'folder',
			'label' => 'Authentication',
			'method' => ''
		)
	),
	'requestLinks' => array(
		'authentication' => array(
			'authentication1' => array(
				'label' => 'Authentication',
				'method' => 'POST'
			)
		)
	),
	'csv-fields' => array(
		'countrypartnershipsquestionnaire' => 'countryname',
		'source' => 'source',
		'supplier' => 'supplier',
		'statusexplorationonboardingactiveinactive' => 'status',
		'sourceofdatainternal' => 'sourceofdatainternal',
		'sourceofdata' => 'sourceofdata',
		'typeofdata' => 'typeofdata',
		'updatedsourceofdata' => 'updatedsourceofdata',
		'updatedtypeofdata' => 'updatedtypeofdata',
		'isocode' => 'countrycode',
		'databaselanguage' => 'databaselanguage',
		'requestid' => 'request_id',
		'countrycode' => 'country_code',
		'firstname' => 'first_name',
		'lastname' => 'last_name',
		'middlename' => 'middle_name',
		'age' => 'age',
		'dateofbirth' => 'dob',
		'yearofbirth' => 'yob',
		'gender' => 'gender',
		'address' => 'address',
		'address1' => 'address1',
		'address2' => 'address2',
		'city' => 'city',
		'state' => 'state',
		'postalcode' => 'zip',
		'idnumber' => 'id_num',
		'idtype' => 'id_type',
		'typeofid' => 'id_type_desc',
		'phone' => 'phone',
		'email' => 'email',
		'marital_status' => 'marital_status',
		'samplerequest' => 'sample',
		'sampleresponse' => 'sample_response',
		'notes' => 'notes',
	),
	'default-code-language' => 'curl',
	'code-languages' => array(
		array(
			'value' => 'c-libcurl',
			'label' => 'C - libcurl',
			'active' => false
		),
		array(
			'value' => 'c-restsharp',
			'label' => 'C# - RestSharp',
			'active' => true
		),
		array(
			'value' => 'curl',
			'label' => 'cURL',
			'active' => true
		),
		array(
			'value' => 'go-native',
			'label' => 'Go - Native',
			'active' => false
		),
		array(
			'value' => 'http',
			'label' => 'HTTP',
			'active' => false
		),
		array(
			'value' => 'java-okhttp',
			'label' => 'Java - OkHttp',
			'active' => true
		),
		array(
			'value' => 'java-unirest',
			'label' => 'Java - Unirest',
			'active' => false
		),
		array(
			'value' => 'javascript-fetch',
			'label' => 'JavaScript - Fetch',
			'active' => false
		),
		array(
			'value' => 'javascript-jquery',
			'label' => 'JavaScript - jQuery',
			'active' => false
		),
		array(
			'value' => 'javascript-xhr',
			'label' => 'JavaScript - XHR',
			'active' => false
		),
		array(
			'value' => 'nodejs-axios',
			'label' => 'NodeJs - Axios',
			'active' => false
		),
		array(
			'value' => 'nodejs-native',
			'label' => 'NodeJs - Native',
			'active' => false
		),
		array(
			'value' => 'nodejs-request',
			'label' => 'NodeJs - Request',
			'active' => true
		),
		array(
			'value' => 'nodejs-unirest',
			'label' => 'NodeJs - Unirest',
			'active' => false
		),
		array(
			'value' => 'objective-c-nsurlsession',
			'label' => 'Objective-C - NSURLSession',
			'active' => false
		),
		array(
			'value' => 'ocaml-cohttp',
			'label' => 'OCaml - Cohttp',
			'active' => false
		),
		array(
			'value' => 'php-curl',
			'label' => 'PHP - cURL',
			'active' => true
		),
		array(
			'value' => 'php-http-request2',
			'label' => 'PHP - HTTP-Request2',
			'active' => false
		),
		array(
			'value' => 'php-pecl-http',
			'label' => 'PHP - pecl-http',
			'active' => false
		),
		array(
			'value' => 'powershell-restmethod',
			'label' => 'PowerShell - RestMethod',
			'active' => false
		),
		array(
			'value' => 'python-http-client',
			'label' => 'Python - http.client',
			'active' => false
		),
		array(
			'value' => 'python-requests',
			'label' => 'Python - Requests',
			'active' => true
		),
		array(
			'value' => 'ruby-net-http',
			'label' => 'Ruby - Net::HTTP',
			'active' => false
		),
		array(
			'value' => 'shell-httpie',
			'label' => 'Shell - Httpie',
			'active' => false
		),
		array(
			'value' => 'shell-wget',
			'label' => 'Shell - wget',
			'active' => false
		),
		array(
			'value' => 'swift-urlsession',
			'label' => 'Swift - URLSession',
			'active' => false
		)
	)
);

$config['description'] = '<p><em>v2.1.0    Updated: Thursday 18th Nov, 2020</em></p>
<p>Welcome to the IDMerit RESTful API. You can use our API to access all of IDMerit\'s identity verification services.</p>';

if (!empty($config['url']['production'])) {
	$config['description'] .= '<p class="urlcode"><strong>Production:</strong> <a href="' . $config['url']['production'] . '">' . $config['url']['production'] . '</a></p>';
}

if (!empty($config['url']['sandbox'])) {
	$config['description'] .= '<p class="urlcode"><strong>TEST URL:</strong>       <a href="' . $config['url']['sandbox'] . '">' . $config['url']['sandbox'] . '</a>  (<em style="font-size:12px;">All the examples in this documentation are based on Test Environment</em>)</p>';
}

$config['description'] .= '
<p>Powered by our IDMVerify Normalized REST API, IDMERIT provides a flexible and robust API methodology facilitating seamless communication to help build and enhance your business processes.  IDMVerify is a REST API (Representational State Transfer API) which uses HTTPS requests to leverage lower bandwidth, thus making it more suitable for global internet usage.</p>

<p>IDMVerify seamlessly integrates with your business website or other gateway to exchange global data to and from our servers.  As a loosely coupled API architecture, whose components are independent, changes in one component will not affect the operation of others. This approach offers optimal flexibility and reusability when components are added, replaced, or modified. IDMERIT checks multiple data sources in the backend and can return results from more than one data source as needed.</p>

<p>As a leader in the identity verification space, IDMERIT will continue to update our technology to better serve the needs of our partners and customers. Our dedicated team of developers work closely with the production team to continually add fields, increase performance and grow our dataset.</p>

<p>JSON is returned by all API responses, including errors. We also have multiple language bindings available (cURL, jQuery, Ruby, Python, Node, PHP, and Go). You can view code to the right, and you can switch the programming language of the examples with the tabs in the top right.

<p>To encourage robust testing, we provide a test mode which allows unlimited test verifications without any cost and our dedicated support team is available to assist you in any manner required.</p>

<p>Our API is also provides a hybrid platform with a cloud developers portal featuring complete API workshop with tools to test our API without any installations. <a href="https://apim.idmerit.com/devportal" target="_blank">Click here</a> to access the developers portal.</p>


<ul>
<li>Only authorised users who have been issued an User Name and Password can access this service</li>
<li>The authorised users understand their obligations and are familiar with, and have agreed to the <a href="https://www.idmerit.com/privacy-policy/">IDMerit Privacy Policy and Terms &amp; Conditions</a> as displayed on the website.</li>
</ul>
<p><strong>To visit our website, please click <a href="https://www.idmerit.com">here</a>.</strong></p>

<h2 id="getting-started">Getting Started</h2>
<p>If you have any questions or comments, please let us know via our <a href="https://idmerit.freshdesk.com/support/tickets/new">Support Portal</a>.</p>

<h3><b>Knowledge Base</b></h3>

<h5>COMMUNICATION METHODOLOGY</h5>

<p>The IDMVerify API methodology is organized into four main sections:</p>
<ul>
<li>End-Point Test Method enables you to verify the accessibility of our API.</li>
<li>Authentication Test Method enables you to verify the validity of the assigned credentials.</li>
<li>Token Generation Method enables you to generate the access token using the provided credentials. The time period that the Token will be valid is determined by IDMERIT.</li>
<li>Verification Method enables you to perform verifications and retrieve results as:
<ul>
<li>Match</li>
<li>Partial Match</li>
<li>No Match</li>
<li>Invalid</li>
<li>No Input</li>
<li>No Data</li>
</ul>
</li>
</ul>

<h5>AUTHENTICATION METHODOLOGY</h5>

<p>As stated above, the IDMVerify API authentication framework is built upon token-based authentication:</p>
<ul>
<li>The Username and Password provided by IDMERIT to the Client.</li>
<li>The user and password posted to IDMVerify API via to request the API to receive an encoded access Token.</li>
<li>This token must be used in all subsequent Authorization headers from the Client side API.</li>
</ul>

<h5>Id Types</h5>
<table>
<thead>
<tr>
<th>#</th>
<th style="text-align: center;">Supported IDs</th>
</tr>
</thead>
<tbody>
<tr><td>1</td><td style="text-align: center;">Passport</td></tr>
<tr><td>2</td><td style="text-align: center;">National ID</td></tr>
<tr><td>3</td><td style="text-align: center;">eID</td></tr>
<tr><td>4</td><td style="text-align: center;">Driver’s License</td></tr>
<tr><td>5</td><td style="text-align: center;">Residence Permit</td></tr>
<tr><td>6</td><td style="text-align: center;">Aadhaar Number (INDIA only)</td></tr>
<tr><td>7</td><td style="text-align: center;">TAX Number</td></tr>
<tr><td>8</td><td style="text-align: center;">SSN</td></tr>
</tbody>
</table>

<h5>Date Of Birth Format</h5>
<p>YYYY-MM-DD</p>

<h5>Gender</h5>
<table>
<thead>
<tr>
<th colspan="4" style="text-align: center;">Gender Options</th>
</tr>
</thead>
<tbody>
<tr><td style="text-align: center;">female</td><td style="text-align: center;">f</td></tr>
<tr><td style="text-align: center;">male</td><td style="text-align: center;">m</td></tr>
</tbody>
</table>

<h5>Country Code Format</h5>
<p>We support only ISO 3166-1 alpha 2 country codes. Please visit <a href="https://en.wikipedia.org/wiki/ISO_3166-1_alpha-2" target="_blank">this link</a> to know more about country codes</p>

</tbody>
</table>

<h5>Supported API Parameters:</h5>

<table>
<thead>
<th style="text-align: center;">Key</th>
<th style="text-align: center;">Possible Results</th>
</thead>
<tbody>
<tr><td style="text-align: center;">country_code</td><td><em>No return value</em></td></tr>
<tr><td style="text-align: center;">first_name</td><td>Match / Partial Match / No Match</td></tr>
<tr><td style="text-align: center;">middle_name</td><td>Match / Partial Match / No Match / No Data / No Input</td></tr>
<tr><td style="text-align: center;">last_name</td><td>Match / Partial Match / No Match</td></tr>
<tr><td style="text-align: center;">dob</td><td>Match / Partial Match / No Match / No Data / No Input</td></tr>
<tr><td style="text-align: center;">gender</td><td>Match / Partial Match / No Match / No Data / No Input</td></tr>
<tr><td style="text-align: center;">address</td><td>Match / Partial Match / No Match / No Data / No Input</td></tr>
<tr><td style="text-align: center;">address1</td><td>Match / Partial Match / No Match / No Data / No Input</td></tr>
<tr><td style="text-align: center;">address2</td><td>Match / Partial Match / No Match / No Data / No Input</td></tr>
<tr><td style="text-align: center;">city</td><td>Match / Partial Match / No Match / No Data / No Input</td></tr>
<tr><td style="text-align: center;">state</td><td>Match / Partial Match / No Match / No Data / No Input</td></tr>
<tr><td style="text-align: center;">zip</td><td>Match / Partial Match / No Match / No Data / No Input</td></tr>
<tr><td style="text-align: center;">id_num</td><td>Match / Partial Match / No Match / No Data / No Input</td></tr>
<tr><td style="text-align: center;">id_type</td><td><em>No return value</em></td></tr>
<tr><td style="text-align: center;">phone</td><td>Match / Partial Match / No Match / No Data / No Input</td></tr>
<tr><td style="text-align: center;">email</td><td>Match / Partial Match / No Match / No Data / No Input</td></tr>
<tr><td style="text-align: center;">request_id</td><td><em>Returns same value</em></td></tr>
<tr><td style="text-align: center;">source</td><td><em>No return value</em></td></tr>
</tbody>
</table>
<p><em style="font-size:12px;"><u>Note</u>:
<ul>
<li>For all sources country_code, request_id, first_name, last_name and source are mandatory fields</li>
<li>Result is based on the string match percentage.
<ul>
<li>Match = More than 85% Match</li>
<li>Partial Match = Less than 85% but greater than 50%</li>
<li>No Match = Less than 50%</li>
<li>No Data = No Match data obtained from source.</li>
<li>No Input = Requested input is blank data</li>
</ul>
</li>
</ul>
</em></p>

<h2 id="codes">ERROR CODES</h2>
<h5>HTTP Error Codes</h5>
<table>
<thead>
<tr>
<th>Code</th>
<th style="text-align: center;">Description</th>
</tr>
</thead>
<tbody>
<tr>
<td>200 - OK</td>
<td style="text-align: center;">The request was successful. If you are getting unexpected results, please check any Status or Error messages that have been returned in the response. If you believe there may be a problem, please raise a ticket with our Support team at <a href="https://idmerit.freshdesk.com/support/tickets/new">https://idmerit.freshdesk.com/support/tickets/new</a>.</td>
</tr>
<tr>
<td>400 - Bad Request</td>
<td style="text-align: center;">The request could not be understood by the server. Please ensure the request is in the appropriate format and all necessary headers have been included.</td>
</tr>
<tr>
<td>403 - Forbidden</td>
<td style="text-align: center;">The request was valid, but the requestor does not have appropriate permissions. Please ensure your username is correct and your access token is still valid. If your access token has expired, you may need to reauthenticate your credentials to get a new token.</td>
</tr>
<tr>
<td>415 - Unsupported Media Type</td>
<td style="text-align: center;">The request entity has a media type which the server or resource does not support. For example, the client uploads an image as image/svg+xml, but the server requires that images use a different format.</td>
</tr>
<tr>
<td>500 - Internal Server Error</td>
<td style="text-align: center;">There was a back-end error when processing the request. Please ensure your request is in the correct format and retry. If you receive this error again, please raise a ticket with our Support team at <a href="https://idmerit.freshdesk.com/support/tickets/new">https://idmerit.freshdesk.com/support/tickets/new</a>.</td>
</tr>
<tr>
<td>522 - Origin Connection Time-out</td>
<td style="text-align: center;">There was a back-end error when processing the request. Please resubmit the request. If you receive this error again, please raise a ticket with our Support team at <a href="https://idmerit.freshdesk.com/support/tickets/new">https://idmerit.freshdesk.com/support/tickets/new</a>.</td>
</tr>
</tbody>
</table>
<h5>SOURCE/OTHER ERRORS</h5>
<p>Please contact our support team at <a href="https://idmerit.freshdesk.com/support/tickets/new">https://idmerit.freshdesk.com/support/tickets/new</a></p>';