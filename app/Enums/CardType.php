<?php declare(strict_types=1);

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static DEFAULT()
 * @method static static CARD_OPTION()
 * @method static static CARD_QUESTION()
 */
final class CardType extends Enum
{
    const DEFAULT       = 'Default';
    const CARD_OPTION   = 'Card Option';
    const CARD_QUESTION = 'Card Question';
}
