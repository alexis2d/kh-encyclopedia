<?php

namespace App\Audit;

use App\Entity\OrderedLink;

/**
 * Retrouve la liste ordonnée des jeux (ou sources) d'un événement avant et après une modification.
 */
final class LinkHistory
{
    /**
     * @param list<OrderedLink>          $current
     * @param list<OrderedLink>          $inserted
     * @param list<OrderedLink>          $deleted
     * @param callable(OrderedLink): int $oldPosition
     *
     * @return list<string>
     */
    public function before(array $current, array $inserted, array $deleted, callable $oldPosition): array
    {
        $previous = [
            ...array_filter($current, fn (OrderedLink $link) => !\in_array($link, $inserted, true)),
            ...$deleted,
        ];
        usort($previous, fn (OrderedLink $a, OrderedLink $b) => $oldPosition($a) <=> $oldPosition($b));

        return array_map(fn (OrderedLink $link) => $link->getTargetId(), $previous);
    }

    /**
     * @param list<OrderedLink> $current
     *
     * @return list<string>
     */
    public function after(array $current): array
    {
        usort($current, fn (OrderedLink $a, OrderedLink $b) => $a->getPosition() <=> $b->getPosition());

        return array_map(fn (OrderedLink $link) => $link->getTargetId(), $current);
    }
}
