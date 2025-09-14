<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| Display Debug backtrace
|--------------------------------------------------------------------------
|
| If set to TRUE, a backtrace will be displayed along with php errors. If
| error_reporting is disabled, the backtrace will not display, regardless
| of this setting
|
*/
defined('SHOW_DEBUG_BACKTRACE') OR define('SHOW_DEBUG_BACKTRACE', TRUE);

/*
|--------------------------------------------------------------------------
| File and Directory Modes
|--------------------------------------------------------------------------
|
| These prefs are used when checking and setting modes when working
| with the file system.  The defaults are fine on servers with proper
| security, but you may wish (or even need) to change the values in
| certain environments (Apache running a separate process for each
| user, PHP under CGI with Apache suEXEC, etc.).  Octal values should
| always be used to set the mode correctly.
|
*/
defined('FILE_READ_MODE')  OR define('FILE_READ_MODE', 0644);
defined('FILE_WRITE_MODE') OR define('FILE_WRITE_MODE', 0666);
defined('DIR_READ_MODE')   OR define('DIR_READ_MODE', 0755);
defined('DIR_WRITE_MODE')  OR define('DIR_WRITE_MODE', 0755);

/*
|--------------------------------------------------------------------------
| File Stream Modes
|--------------------------------------------------------------------------
|
| These modes are used when working with fopen()/popen()
|
*/
defined('FOPEN_READ')                           OR define('FOPEN_READ', 'rb');
defined('FOPEN_READ_WRITE')                     OR define('FOPEN_READ_WRITE', 'r+b');
defined('FOPEN_WRITE_CREATE_DESTRUCTIVE')       OR define('FOPEN_WRITE_CREATE_DESTRUCTIVE', 'wb'); // truncates existing file data, use with care
defined('FOPEN_READ_WRITE_CREATE_DESTRUCTIVE')  OR define('FOPEN_READ_WRITE_CREATE_DESTRUCTIVE', 'w+b'); // truncates existing file data, use with care
defined('FOPEN_WRITE_CREATE')                   OR define('FOPEN_WRITE_CREATE', 'ab');
defined('FOPEN_READ_WRITE_CREATE')              OR define('FOPEN_READ_WRITE_CREATE', 'a+b');
defined('FOPEN_WRITE_CREATE_STRICT')            OR define('FOPEN_WRITE_CREATE_STRICT', 'xb');
defined('FOPEN_READ_WRITE_CREATE_STRICT')       OR define('FOPEN_READ_WRITE_CREATE_STRICT', 'x+b');

/*
|--------------------------------------------------------------------------
| Exit Status Codes
|--------------------------------------------------------------------------
|
| Used to indicate the conditions under which the script is exit()ing.
| While there is no universal standard for error codes, there are some
| broad conventions.  Three such conventions are mentioned below, for
| those who wish to make use of them.  The CodeIgniter defaults were
| chosen for the least overlap with these conventions, while still
| leaving room for others to be defined in future versions and user
| applications.
|
| The three main conventions used for determining exit status codes
| are as follows:
|
|    Standard C/C++ Library (stdlibc):
|       http://www.gnu.org/software/libc/manual/html_node/Exit-Status.html
|       (This link also contains other GNU-specific conventions)
|    BSD sysexits.h:
|       http://www.gsp.com/cgi-bin/man.cgi?section=3&topic=sysexits
|    Bash scripting:
|       http://tldp.org/LDP/abs/html/exitcodes.html
|
*/
defined('EXIT_SUCCESS')        OR define('EXIT_SUCCESS', 0); // no errors
defined('EXIT_ERROR')          OR define('EXIT_ERROR', 1); // generic error
defined('EXIT_CONFIG')         OR define('EXIT_CONFIG', 3); // configuration error
defined('EXIT_UNKNOWN_FILE')   OR define('EXIT_UNKNOWN_FILE', 4); // file not found
defined('EXIT_UNKNOWN_CLASS')  OR define('EXIT_UNKNOWN_CLASS', 5); // unknown class
defined('EXIT_UNKNOWN_METHOD') OR define('EXIT_UNKNOWN_METHOD', 6); // unknown class member
defined('EXIT_USER_INPUT')     OR define('EXIT_USER_INPUT', 7); // invalid user input
defined('EXIT_DATABASE')       OR define('EXIT_DATABASE', 8); // database error
defined('EXIT__AUTO_MIN')      OR define('EXIT__AUTO_MIN', 9); // lowest automatically-assigned error code
defined('EXIT__AUTO_MAX')      OR define('EXIT__AUTO_MAX', 125); // highest automatically-assigned error code
defined('STYLE_URL') OR define('STYLE_URL', 'http://localhost/ptax/');




// csc api
// defined('CLIENT_ID')               OR define('CLIENT_ID'    , 'a9a7e0b6-5812-4a98-c52c-8bec04d1d4dd');
// defined('CLIENT_SECRET')           OR define('CLIENT_SECRET', 'bnj9oqNzrJHD');
// defined('CLIENT_TOKEN')            OR define('CLIENT_TOKEN' , 'xZLRBwkrxesePwsm');

// defined('REDIRECT_URI')            OR define('REDIRECT_URI'          , 'http://45.79.121.38/construction_worker_ver1.7/index.php/new-register');

// defined('AUTHORIZATION_ENDPOINT')  OR define('AUTHORIZATION_ENDPOINT', 'https://connectuat.csccloud.in/account/authorize');
// defined('TOKEN_ENDPOINT')          OR define('TOKEN_ENDPOINT'        , 'https://connectuat.csccloud.in/account/token');
// defined('RESOURCE_URL')            OR define('RESOURCE_URL'          , 'https://connectuat.csccloud.in/account/resource');


defined('CLIENT_ID')               OR define('CLIENT_ID'    , 'a9a7e0b6-5812-4a98-c52c-8bec04d1d4dd');
defined('CLIENT_SECRET')           OR define('CLIENT_SECRET', 'lHwjegofLJbh');
defined('CLIENT_TOKEN')            OR define('CLIENT_TOKEN' , 'jhl8R8kTZMJOyvbz');

// defined('REDIRECT_URI')            OR define('REDIRECT_URI'          , 'http://194.195.113.197/ptax/Selfassesment/');
// defined('REDIRECT_URI')            OR define('REDIRECT_URI'          , 'http://194.195.113.197/ptax/Csc/cscResponse');
defined('REDIRECT_URI')            OR define('REDIRECT_URI'          , 'http://localhost:80/ptax/Selfassesment/');

defined('AUTHORIZATION_ENDPOINT')  OR define('AUTHORIZATION_ENDPOINT', 'https://connectuat.csccloud.in/account/authorize');
defined('TOKEN_ENDPOINT')          OR define('TOKEN_ENDPOINT'        , 'https://connectuat.csccloud.in/account/token');
defined('RESOURCE_URL')            OR define('RESOURCE_URL'          , 'https://connectuat.csccloud.in/account/resource');



//CSC Mercent

defined('MERCHANT_ID')   OR define('MERCHANT_ID' , '92308', TRUE);
defined('PUBLIC_KEY')    OR define('PUBLIC_KEY', 'LS0tLS1CRUdJTiBQVUJMSUMgS0VZLS0tLS0NCk1JR2ZNQTBHQ1NxR1NJYjNEUUVCQVFVQUE0R05BRENCaVFLQmdRQzF0aGdDbk4rVER3UDlCbnpqRlNyblZKTWkNCk1XQS92TVVZNVlXYzdTTFpaU1RHUWpNTnRxc0ZmNy9oaklXZkUwS3pucXZadDI1Wjk1ZVZoN3l6TVVpNVpQTzENCll0Njd4V2k5ZXZ1MlA2dklid3JheTVFQnJhS2RlZmVoMG1CVmV5MGJ0empMVmlobzN3Z0pLS2JQRHdsekVlZ3UNCjB6NjFjeTN0ditYL281akxZd0lEQVFBQg0KLS0tLS1FTkQgUFVCTElDIEtFWS0tLS0t', TRUE);
defined('PRIVATE_KEY')   OR define('PRIVATE_KEY' , 'LS0tLS1CRUdJTiBQUklWQVRFIEtFWS0tLS0tDQpNSUlDZUFJQkFEQU5CZ2txaGtpRzl3MEJBUUVGQUFTQ0FtSXdnZ0plQWdFQUFvR0JBTDRDUlNOYlMzYWVHY1l0DQprYW8zcWJxdTFnR0Z3R3d6Mm1FL2RuOXM2SmU3Y3E3andlcnJFMURPdGZjK2RVOHV3TTJFMFNGMHVGeUV3UnBZDQoyT0ZrTVFpcHdvYmMxZnVrZmowczduOXNsWk9pK0lJcDhnSGNyeWtDaTZ0M0hkaDdmcGtUcWpZUC9RSTBoUGUrDQpKQjBSbXRtbTZqSHNjWWxKQVJvRFg4ckRaMXdaQWdNQkFBRUNnWUFPczhCRHh4bWt1UUVIaTVrYzBhZkpjU1BRDQpCRmhxUnV6YjMzdzh5ZUdKZEJDZ3BiRG9pMzM0SDdhR3hnZHZ0QTlwRjZEUzlPUWJESTZnaWtWbDAwblQzcUxIDQprbEZEVDNobG0xZlh5cTltQ2Fud0ZuVTFGbTh1aCtvb3BZWGhjNFNOYzBUamhvTHQwNFdadXpsQyt6YmlFMUhzDQo2R0NkMzRyQWRxdk5zdlNUZ1FKQkFPSGdJdk9QSG9GUVVzc3hUY2svMitPS0dGaEh6bGNxZ2JIT0NoajBNS3dJDQowb3hyclluWUdlTmxRNzJ6MmsrUkd6UDhRT3F3UmY3UHl3WEphMkhNR3drQ1FRRFhXWklNUlIyZUs4cVhMWkFEDQp6R3JveHpuS0lNSTBlcWpnSU9jQUNSaGVJQTZHdU9vd1RNV3BwbFF4anhoNncwRTlrWmlsWlJGbml0Q2NKRFltDQpFcXlSQWtFQXYyWmNkNks1S0w3VnlaUzM0MmNYZjFLUG1vOE9URkthbi82R0Urc29LejgybXdMTGhOajM1dmJ5DQpWaGZIVUZFWGlnK2hPcjJ3TW1JR0daczZRUjdoY1FKQkFLVC9Ec1J4N0RoMUt2cmJ3UHo0RVcyYXYyOWIzQkJqDQpicUtTOHdwMjdZR29wQmlhODJ2Z1ZvNGVUMkhOVnA4d25QcjBZL1ZOVTZGMm5WRVUrWndBTU5FQ1FRRFdWN1NCDQpIbVlCWURlclNycnIvZUF0MVdrN3ZMMld4bTZkODEveng5b3Q3V0pBK3VBQTN6ZkhneTVnZXY5T0dSZUR5Z1kvDQp1bnRteVRMV0ZsbG44M1dDDQotLS0tLUVORCBQUklWQVRFIEtFWS0tLS0t', TRUE);
//End of bridge_config ..