<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AIDeepSign\V20260511\Models\ExtractTextWatermarkResponseBody;

use AlibabaCloud\Dara\Model;

class pointSummary extends Model
{
    /**
     * @var int
     */
    public $detected;

    /**
     * @var string
     */
    public $layer;

    /**
     * @var int
     */
    public $matched;
    protected $_name = [
        'detected' => 'Detected',
        'layer' => 'Layer',
        'matched' => 'Matched',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->detected) {
            $res['Detected'] = $this->detected;
        }

        if (null !== $this->layer) {
            $res['Layer'] = $this->layer;
        }

        if (null !== $this->matched) {
            $res['Matched'] = $this->matched;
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
        if (isset($map['Detected'])) {
            $model->detected = $map['Detected'];
        }

        if (isset($map['Layer'])) {
            $model->layer = $map['Layer'];
        }

        if (isset($map['Matched'])) {
            $model->matched = $map['Matched'];
        }

        return $model;
    }
}
