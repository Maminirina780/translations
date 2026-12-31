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

// Migration language settings
return [
    // Migration Runner
    'missingTable'  => 'Tsy maintsy faritana ny tabilao migrations.',
    'disabled'      => 'Voapetraka ny migrations saingy tsy mandeha na diso fikirana.',
    'notFound'      => 'Tsy hita ny rakitra migration: ',
    'batchNotFound' => 'Tsy hita ny batch kendrena: ',
    'empty'         => 'Tsy nahitana rakitra migration',
    'gap'           => 'Misy elanelana amin\'ny filaharan\'ny migration eo akaikin\'ny laharan\'ny kinova: ',
    'classNotFound' => 'Tsy hita ny kilasy migration "%s".',
    'missingMethod' => 'Tsy manana fomba "%s" ny kilasy migration.',
    'locked'        => 'Efa misy migrations mandeha amin\'ny process hafa. Avela handalo ity.',

    // Migration Command
    'migHelpLatest'   => "\t\tMamindra ny tahiry angona ho amin'ny migration farany misy.",
    'migHelpCurrent'  => "\t\tMamindra ny tahiry angona ho amin'ny kinova voafaritra ho 'current' ao amin'ny fikirana.",
    'migHelpVersion'  => "\tMamindra ny tahiry angona ho amin'ny kinova {v}.",
    'migHelpRollback' => "\tMampandeha ny migrations rehetra mihemotra ('down') hatramin'ny kinova 0.",
    'migHelpRefresh'  => "\t\tManafoana sy mamerina mampandeha ny migrations rehetra hanavaozana ny tahiry angona.",
    'migHelpSeed'     => "\tMampandeha ny seeder antsoina hoe [name].",
    'migCreate'       => "\tMamorona migration vaovao antsoina hoe [name]",
    'nameMigration'   => 'Omeo anarana ny rakitra migration',
    'migNumberError'  => 'Tsy maintsy isa telo ny laharan\'ny migration ary tsy mahazo misy elanelana ny filaharana.',
    'rollBackConfirm' => 'Azonao antoka ve fa te hiverina amin\'ny kinova teo aloha ianao?',
    'refreshConfirm'  => 'Azonao antoka ve fa te hanavao ianao?',

    'latest'            => 'Mampandeha ny migrations vaovao rehetra...',
    'generalFault'      => 'Tsy nahomby ny migration!',
    'migrated'          => 'Vita ny migrations.',
    'migInvalidVersion' => 'Tsy manan-kery ny laharan\'ny kinova nomena.',
    'toVersionPH'       => 'Mamindra ho amin\'ny kinova %s...',
    'toVersion'         => 'Mamindra ho amin\'ny kinova ankehitriny...',
    'rollingBack'       => 'Mamerina ny migrations ho amin\'ny batch: ',
    'noneFound'         => 'Tsy nisy migrations hita.',
    'migSeeder'         => 'Anaran\'ny seeder',
    'migMissingSeeder'  => 'Tsy maintsy manome anaran\'ny seeder ianao.',
    'nameSeeder'        => 'Omeo anarana ny rakitra seeder',
    'removed'           => 'Mamerina: ',
    'added'             => 'Mampandeha: ',

    // Migrate Status
    'namespace' => 'Sehatra anarana (namespace)',
    'filename'  => 'Anaran-drakitra',
    'version'   => 'Kinova',
    'group'     => 'Vondrona',
    'on'        => 'Daty nanaovana migration: ',
    'batch'     => 'Andiany (batch)',
];
