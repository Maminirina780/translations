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

// Email language settings
return [
    'mustBeArray'           => 'Array no tsy maintsy omena ny fomba fanamarinana mailaka.',
    'invalidAddress'        => 'Adiresy mailaka tsy manan-kery: "{0}"',
    'attachmentMissing'     => 'Tsy hita ity rakitra ampiarahina amin’ny mailaka ity: "{0}"',
    'attachmentUnreadable'  => 'Tsy afaka manokatra ity rakitra ampiarahina ity: "{0}"',
    'noFrom'                => 'Tsy afaka mandefa mailaka raha tsy misy lohateny "From".',
    'noRecipients'          => 'Tsy maintsy ampidirina ny mpandray: To, Cc na Bcc',
    'sendFailurePHPMail'    => 'Tsy afaka mandefa mailaka amin\'ny PHP mail(). Mety tsy voalamina handefa mailaka amin\'io fomba io ny mpizara anao.',
    'sendFailureSendmail'   => 'Tsy afaka mandefa mailaka amin\'ny Sendmail. Mety tsy voalamina handefa mailaka amin\'io fomba io ny mpizara anao.',
    'sendFailureSmtp'       => 'Tsy afaka mandefa mailaka amin\'ny SMTP. Mety tsy voalamina handefa mailaka amin\'io fomba io ny mpizara anao.',
    'sent'                  => 'Voalefa soa aman-tsara ny hafatrao tamin\'ity protocol ity: {0}',
    'noSocket'              => 'Tsy afaka manokatra socket ho an\'ny Sendmail. Hamarino ny fikirana.',
    'noHostname'            => 'Tsy namaritra hostname SMTP ianao.',
    'SMTPError'             => 'Nisy izao hadisoana SMTP izao: {0}',
    'noSMTPAuth'            => 'Hadisoana: tsy maintsy mametraka solonanarana sy tenimiafina SMTP ianao.',
    'invalidSMTPAuthMethod' => 'Hadisoana: tsy tohanan’ny CodeIgniter ny fomba fanomezan-dalana SMTP "{0}". Ampiasao ny fomba "login" na "plain".',
    'failureSMTPAuthMethod' => 'Tsy afaka manomboka ny baiko AUTH. Mety tsy voalamina hampiasa ny fomba fanamarinana AUTH {0} ny mpizara anao.',
    'SMTPAuthCredentials'   => 'Tsy nahomby ny fanamarinana ny mombamomba ny fidiran\'ny mpampiasa. Hadisoana: {0}',
    'SMTPAuthUsername'      => 'Tsy nahomby ny fanamarinana ny solonanarana. Hadisoana: {0}',
    'SMTPAuthPassword'      => 'Tsy nahomby ny fanamarinana ny tenimiafina. Hadisoana: {0}',
    'SMTPDataFailure'       => 'Tsy afaka mandefa angona: {0}',
    'exitStatus'            => 'Kaodin\'ny sata fivoahana: {0}',
    // @deprecated
    'failedSMTPLogin' => 'Tsy nahomby ny fandefasana ny baiko AUTH LOGIN. Hadisoana: {0}',
];
