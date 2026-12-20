<?php

declare(strict_types=1);

namespace App\Controller;

use App\Module\DailyQuote\Model\DailyQuote;
use DateTimeImmutable;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Daily quote controller.
 */
class DailyQuoteController extends BaseController
{
    /**
     * Json response action.
     */
    #[Route('/dailyquote/json', name: 'dailyquote_json')]
    public function jsonAction(): Response
    {
        $dailyQuote = $this->getTodaysQuote();

        return new JsonResponse([
            'date'   => $dailyQuote->date->format('Y-m-d'),
            'text'   => $dailyQuote->text,
            'author' => $dailyQuote->author,
        ]);
    }

    /**
     * Returns todays quote.
     */
    private function getTodaysQuote(): DailyQuote
    {
        $today = new DateTimeImmutable();

        $dailyQuote = DailyQuote::loadByDate($today);
        if ($dailyQuote === null) {
            $oldestQuote = DailyQuote::loadOldest();
            $oldestQuote->date = $today;
            $oldestQuote->save();

            $dailyQuote = DailyQuote::loadByDate($today);
        }

        return $dailyQuote;
    }
}
