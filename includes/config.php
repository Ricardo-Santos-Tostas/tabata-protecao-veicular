<?php
declare(strict_types=1);

const SITE_NAME = 'Tábata Andrade';
const SITE_ROLE = 'Consultora Universo AGV';
const SITE_TAGLINE = 'Proteção veicular com atendimento pessoal';
const WHATSAPP_NUMBER = '5571996153773';
const WHATSAPP_URL = 'https://wa.me/' . WHATSAPP_NUMBER;
const WHATSAPP_MSG = 'Olá Tábata! Gostaria de uma cotação de proteção veicular.';
const INSTAGRAM_URL = 'https://www.instagram.com/ftabata094/';
const AGV_URL = 'https://www.universoagv.com.br/';

function wa_link(?string $text = null): string
{
    $msg = $text ?? WHATSAPP_MSG;
    return WHATSAPP_URL . '?text=' . rawurlencode($msg);
}
