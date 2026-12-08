<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AIDeepSign\V20260511\Models;

use AlibabaCloud\Dara\Model;

class ExtractTextWatermarkRequest extends Model
{
    /**
     * @var bool
     */
    public $fromStart;

    /**
     * @var bool
     */
    public $includePoints;

    /**
     * @var string
     */
    public $text;
    protected $_name = [
        'fromStart' => 'FromStart',
        'includePoints' => 'IncludePoints',
        'text' => 'Text',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->fromStart) {
            $res['FromStart'] = $this->fromStart;
        }

        if (null !== $this->includePoints) {
            $res['IncludePoints'] = $this->includePoints;
        }

        if (null !== $this->text) {
            $res['Text'] = $this->text;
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
        if (isset($map['FromStart'])) {
            $model->fromStart = $map['FromStart'];
        }

        if (isset($map['IncludePoints'])) {
            $model->includePoints = $map['IncludePoints'];
        }

        if (isset($map['Text'])) {
            $model->text = $map['Text'];
        }

        return $model;
    }
}
