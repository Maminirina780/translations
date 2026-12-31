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

// Validation language settings
return [
    // Core Messages
    'noRuleSets'      => 'Tsy nisy fitsipika voafaritra tao amin\'ny fikirana Validation.',
    'ruleNotFound'    => 'Tsy fitsipika manan-kery ny "{0}".',
    'groupNotFound'   => 'Tsy vondron-tsipika fanamarinana ny "{0}".',
    'groupNotArray'   => 'Tsy maintsy array ny vondron-tsipika "{0}".',
    'invalidTemplate' => 'Tsy template Validation manan-kery ny "{0}".',

    // Rule Messages
    'alpha'                 => 'Tsy mahazo misy afa-tsy litera ny saha {field}.',
    'alpha_dash'            => 'Litera, isa, tsipika ambany ary tsipi-panohizana ihany no azo ampidirina ao amin\'ny saha {field}.',
    'alpha_numeric'         => 'Litera sy isa ihany no azo ampidirina ao amin\'ny saha {field}.',
    'alpha_numeric_punct'   => 'Litera, isa, elanelana ary ireto tarehintsoratra ireto ihany no azo ampidirina ao amin\'ny saha {field}: ~ ! # $ % & * - _ + = | : .',
    'alpha_numeric_space'   => 'Litera, isa ary elanelana ihany no azo ampidirina ao amin\'ny saha {field}.',
    'alpha_space'           => 'Litera sy elanelana ihany no azo ampidirina ao amin\'ny saha {field}.',
    'decimal'               => 'Tsy maintsy misy isa desimala ny saha {field}.',
    'differs'               => 'Tsy maintsy tsy mitovy amin\'ny saha {param} ny saha {field}.',
    'equals'                => 'Tsy maintsy mitovy tanteraka amin\'ity ny saha {field}: {param}.',
    'exact_length'          => 'Tsy maintsy misy tarehintsoratra {param} katroka ny saha {field}.',
    'field_exists'          => 'Tsy maintsy misy ny saha {field}.',
    'greater_than'          => 'Tsy maintsy misy isa lehibe noho ny {param} ny saha {field}.',
    'greater_than_equal_to' => 'Tsy maintsy misy isa lehibe noho na mitovy amin\'ny {param} ny saha {field}.',
    'hex'                   => 'Tarehintsoratra hexadecimal ihany no azo ampidirina ao amin\'ny saha {field}.',
    'in_list'               => 'Tsy maintsy iray amin\'ireto ny saha {field}: {param}.',
    'integer'               => 'Tsy maintsy misy isa manontolo ny saha {field}.',
    'is_natural'            => 'Tarehimarika ihany no azo ampidirina ao amin\'ny saha {field}.',
    'is_natural_no_zero'    => 'Tarehimarika ihany no azo ampidirina ao amin\'ny saha {field}, ary tsy maintsy lehibe noho ny aotra ny sandany.',
    'is_not_unique'         => 'Tsy maintsy misy sanda efa ao amin\'ny tahiry angona ny saha {field}.',
    'is_unique'             => 'Tsy maintsy misy sanda tokana ny saha {field}.',
    'less_than'             => 'Tsy maintsy misy isa kely noho ny {param} ny saha {field}.',
    'less_than_equal_to'    => 'Tsy maintsy misy isa kely noho na mitovy amin\'ny {param} ny saha {field}.',
    'matches'               => 'Tsy mifanaraka amin\'ny saha {param} ny saha {field}.',
    'max_length'            => 'Tsy mahazo mihoatra ny tarehintsoratra {param} ny halavan\'ny saha {field}.',
    'min_length'            => 'Tsy maintsy misy tarehintsoratra {param} farafahakeliny ny saha {field}.',
    'not_equals'            => 'Tsy mahazo mitovy amin\'ity ny saha {field}: {param}.',
    'not_in_list'           => 'Tsy mahazo iray amin\'ireto ny saha {field}: {param}.',
    'numeric'               => 'Isa ihany no azo ampidirina ao amin\'ny saha {field}.',
    'regex_match'           => 'Tsy amin\'ny endrika marina ny saha {field}.',
    'required'              => 'Tsy maintsy fenoina ny saha {field}.',
    'required_with'         => 'Tsy maintsy fenoina ny saha {field} rehefa misy ny {param}.',
    'required_without'      => 'Tsy maintsy fenoina ny saha {field} rehefa tsy misy ny {param}.',
    'string'                => 'Tsy maintsy string manan-kery ny saha {field}.',
    'timezone'              => 'Tsy maintsy faritra ora manan-kery ny saha {field}.',
    'valid_base64'          => 'Tsy maintsy string base64 manan-kery ny saha {field}.',
    'valid_email'           => 'Tsy maintsy misy adiresy mailaka manan-kery ny saha {field}.',
    'valid_emails'          => 'Tsy maintsy adiresy mailaka manan-kery daholo no ao amin\'ny saha {field}.',
    'valid_ip'              => 'Tsy maintsy misy adiresy IP manan-kery ny saha {field}.',
    'valid_url'             => 'Tsy maintsy misy URL manan-kery ny saha {field}.',
    'valid_url_strict'      => 'Tsy maintsy misy URL manan-kery ny saha {field}.',
    'valid_date'            => 'Tsy maintsy misy daty manan-kery ny saha {field}.',
    'valid_json'            => 'Tsy maintsy misy JSON manan-kery ny saha {field}.',

    // Credit Cards
    'valid_cc_number' => 'Toa tsy laharan\'ny karatra fandoavam-bola manan-kery ny {field}.',

    // Files
    'uploaded' => 'Tsy rakitra voakatra manan-kery ny {field}.',
    'max_size' => 'Lehibe loatra ny rakitra {field}.',
    'is_image' => 'Tsy rakitra sary voakatra manan-kery ny {field}.',
    'mime_in'  => 'Tsy manana karazana MIME manan-kery ny {field}.',
    'ext_in'   => 'Tsy manana fanitarana rakitra manan-kery ny {field}.',
    'max_dims' => 'Tsy sary ny {field}, na malalaka loatra na avo loatra.',
    'min_dims' => 'Tsy sary ny {field}, na tsy ampy ny sakany na ny haavony.',
];
