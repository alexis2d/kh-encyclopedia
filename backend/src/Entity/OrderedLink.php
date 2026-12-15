<?php

namespace App\Entity;

interface OrderedLink
{
    public function getEvent(): Event;

    public function getTargetId(): string;

    public function getPosition(): int;
}
