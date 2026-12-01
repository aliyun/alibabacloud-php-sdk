<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models\GetEntityPortraitStatusResponseBody;

use AlibabaCloud\Dara\Model;

class dimensions extends Model
{
    /**
     * @var string
     */
    public $dimension;

    /**
     * @var bool
     */
    public $isStale;

    /**
     * @var string
     */
    public $lastRefreshFailedAt;

    /**
     * @var string
     */
    public $lastRefreshedAt;
    protected $_name = [
        'dimension' => 'dimension',
        'isStale' => 'isStale',
        'lastRefreshFailedAt' => 'lastRefreshFailedAt',
        'lastRefreshedAt' => 'lastRefreshedAt',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->dimension) {
            $res['dimension'] = $this->dimension;
        }

        if (null !== $this->isStale) {
            $res['isStale'] = $this->isStale;
        }

        if (null !== $this->lastRefreshFailedAt) {
            $res['lastRefreshFailedAt'] = $this->lastRefreshFailedAt;
        }

        if (null !== $this->lastRefreshedAt) {
            $res['lastRefreshedAt'] = $this->lastRefreshedAt;
        }

        return $res;
    }

    public function toMap($noStream = false)
    {
        return $this->toArray($noStream);
    }

    public static function fromMap($map = [])
    {
        $model = new self();
        if (isset($map['dimension'])) {
            $model->dimension = $map['dimension'];
        }

        if (isset($map['isStale'])) {
            $model->isStale = $map['isStale'];
        }

        if (isset($map['lastRefreshFailedAt'])) {
            $model->lastRefreshFailedAt = $map['lastRefreshFailedAt'];
        }

        if (isset($map['lastRefreshedAt'])) {
            $model->lastRefreshedAt = $map['lastRefreshedAt'];
        }

        return $model;
    }
}
