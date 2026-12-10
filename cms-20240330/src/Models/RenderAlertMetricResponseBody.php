<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class RenderAlertMetricResponseBody extends Model
{
    /**
     * @var string
     */
    public $alertMetricId;

    /**
     * @var string
     */
    public $expr;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'alertMetricId' => 'alertMetricId',
        'expr' => 'expr',
        'requestId' => 'requestId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->alertMetricId) {
            $res['alertMetricId'] = $this->alertMetricId;
        }

        if (null !== $this->expr) {
            $res['expr'] = $this->expr;
        }

        if (null !== $this->requestId) {
            $res['requestId'] = $this->requestId;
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
        if (isset($map['alertMetricId'])) {
            $model->alertMetricId = $map['alertMetricId'];
        }

        if (isset($map['expr'])) {
            $model->expr = $map['expr'];
        }

        if (isset($map['requestId'])) {
            $model->requestId = $map['requestId'];
        }

        return $model;
    }
}
