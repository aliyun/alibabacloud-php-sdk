<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models\CountAlertHistoriesByTimeResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var string
     */
    public $subGroupFieldValue;

    /**
     * @var int
     */
    public $ts;

    /**
     * @var int
     */
    public $value;
    protected $_name = [
        'subGroupFieldValue' => 'subGroupFieldValue',
        'ts' => 'ts',
        'value' => 'value',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->subGroupFieldValue) {
            $res['subGroupFieldValue'] = $this->subGroupFieldValue;
        }

        if (null !== $this->ts) {
            $res['ts'] = $this->ts;
        }

        if (null !== $this->value) {
            $res['value'] = $this->value;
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
        if (isset($map['subGroupFieldValue'])) {
            $model->subGroupFieldValue = $map['subGroupFieldValue'];
        }

        if (isset($map['ts'])) {
            $model->ts = $map['ts'];
        }

        if (isset($map['value'])) {
            $model->value = $map['value'];
        }

        return $model;
    }
}
