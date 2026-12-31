<?php

declare(strict_types=1);

/**
 * This file is part of CodeIgniter 4 framework.
 *
 * (c) CodeIgniter Foundation <admin@codeigniter.com>
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 */

// HTTP language settings
return [
    // CurlRequest
    'missingCurl'     => 'Tsy maintsy ampandehanana ny CURL raha hampiasa ny kilasy CURLRequest.',
    'invalidSSLKey'   => 'Tsy afaka mametraka SSL Key. Tsy rakitra manan-kery ny "{0}".',
    'sslCertNotFound' => 'Tsy hita ny taratasy fanamarinana SSL ao amin’ny: "{0}"',
    'curlError'       => '{0} : {1}',

    // IncomingRequest
    'invalidNegotiationType' => 'Tsy karazana negotiation manan-kery ny "{0}". Tsy maintsy iray amin’ireto: media, charset, encoding, language.',
    'invalidJSON'            => 'Tsy nahomby ny famakafakana ny string JSON. Hadisoana: {0}',
    'unsupportedJSONFormat'  => 'Tsy tohanana ny endrika JSON nomena.',

    // Message
    'invalidHTTPProtocol' => 'Kinovan\'ny protocol HTTP tsy manan-kery: {0}',

    // Negotiate
    'emptySupportedNegotiations' => 'Tsy maintsy manome array misy sanda tohanana ho an\'ny Negotiation rehetra ianao.',

    // RedirectResponse
    'invalidRoute' => 'Tsy hita ny route ho an’ny "{0}".',

    // DownloadResponse
    'cannotSetBinary'        => 'Tsy afaka mametraka binary rehefa mametraka filepath.',
    'cannotSetFilepath'      => 'Tsy afaka mametraka filepath rehefa mametraka binary: "{0}"',
    'notFoundDownloadSource' => 'Tsy hita ny loharanon\'ny vatan\'ny download.',
    'cannotSetCache'         => 'Tsy tohanana ny caching amin\'ny download.',
    'cannotSetStatusCode'    => 'Tsy tohanana ny fanovana kaodin-tsata amin\'ny download. Kaody: {0}, antony: {1}',

    // Response
    'missingResponseStatus' => 'Tsy misy kaodin-tsata ny valin\'ny HTTP',
    'invalidStatusCode'     => 'Tsy kaodin-tsata HTTP manan-kery ny {0}',
    'unknownStatusCode'     => 'Kaodin-tsata HTTP tsy fantatra no nomena, tsy misy hafatra: {0}',

    // URI
    'cannotParseURI'       => 'Tsy afaka mamakafaka URI: "{0}"',
    'segmentOutOfRange'    => 'Mihoatra ny fetra ny segment an’ny URI fangatahana: "{0}"',
    'invalidPort'          => 'Tsy maintsy eo anelanelan\'ny 1 sy 65535 ny port. Nomena: {0}',
    'malformedQueryString' => 'Tsy mahazo misy fragment URI ny query string.',

    // Page Not Found
    'pageNotFound'       => 'Tsy hita ny pejy',
    'emptyController'    => 'Tsy nisy Controller voafaritra.',
    'controllerNotFound' => 'Tsy hita ny Controller na ny fomba ao aminy: {0}::{1}',
    'methodNotFound'     => 'Tsy hita ny fomba ao amin’ny Controller: "{0}"',
    'localeNotSupported' => 'Tsy tohanana ny locale: {0}',

    // CSRF
    // @deprecated use 'Security.disallowedAction'
    'disallowedAction' => 'Tsy azo atao ny asa nangatahinao.',

    // Uploaded file moving
    'alreadyMoved'    => 'Efa nafindra ny rakitra nampakarina.',
    'invalidFile'     => 'Tsy rakitra manan-kery ny rakitra niandohana.',
    'invalidFileName' => 'Tsy manan-kery ny anaran\'ny rakitra nampakarina.',
    'moveFailed'      => 'Tsy afaka namindra ny rakitra "{0}" ho any amin’ny "{1}". Antony: {2}',

    'uploadErrOk'        => 'Voakatra soa aman-tsara ny rakitra.',
    'uploadErrIniSize'   => 'Mihoatra ny fetra ao amin’ny directive ini upload_max_filesize ny rakitra "%s".',
    'uploadErrFormSize'  => 'Mihoatra ny fetra fampakarana voafaritra ao amin’ny formulaire ny rakitra "%s".',
    'uploadErrPartial'   => 'Ampahany ihany tamin’ny rakitra "%s" no voakatra.',
    'uploadErrNoFile'    => 'Tsy nisy rakitra nampakarina.',
    'uploadErrCantWrite' => 'Tsy afaka nosoratana tao amin’ny kapila ny rakitra "%s".',
    'uploadErrNoTmpDir'  => 'Tsy afaka nampakatra rakitra: tsy misy ny lahatahiry vonjimaika.',
    'uploadErrExtension' => 'Fanitarana PHP no nampijanona ny fampakarana rakitra.',
    'uploadErrUnknown'   => 'Tsy voakatra ny rakitra "%s" noho ny hadisoana tsy fantatra.',

    // SameSite setting
    // @deprecated
    'invalidSameSiteSetting' => 'None, Lax, Strict na string foana no tsy maintsy fikirana SameSite. Nomena: {0}',
];
