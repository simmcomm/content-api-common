<?php

namespace Flowly\Content\Request\Part;

use Flowly\Content\Request\Constants;
use Symfony\Component\Validator\Constraints as Assert;

trait OrderTrait
{
    #[Assert\Choice(
        choices: Constants::ORDER_BY_FIELDS,
        message: "Query parameter 'orderBy' must be one of {{ choices }}, '{{ value }}' given.",
    )]
    private string $orderBy = 'added';

    #[Assert\Choice(
        choices: ['asc', 'desc'],
        message: "Query parameter 'orderDir' must be one of {{ choices }}, '{{ value }}' given.",
    )]
    private ?string $orderDir = null;

    /**
     * @return string
     */
    public function getOrderBy(): string
    {
        return $this->orderBy;
    }

    /**
     * @param string $orderBy
     *
     * @return static
     */
    public function setOrderBy(string $orderBy)
    {
        $this->orderBy = $orderBy;

        return $this;
    }

    /**
     * The direction that was set, or the server's default for the current orderBy field.
     */
    public function getOrderDir(): string
    {
        return $this->orderDir ?? Constants::ORDER_DIR_DEFAULTS[$this->orderBy] ?? 'desc';
    }

    /**
     * @param string|null $orderDir null leaves the direction to the server's default for the orderBy field
     *
     * @return static
     */
    public function setOrderDir(?string $orderDir)
    {
        $this->orderDir = $orderDir;

        return $this;
    }
}
