<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\CreateAtomicIndexRequest\command;

use AlibabaCloud\Dara\Model;

class logics extends Model
{
    /**
     * @var string
     */
    public $expression;

    /**
     * @var bool
     */
    public $isAccSum;

    /**
     * @var int
     */
    public $modelId;

    /**
     * @var int
     */
    public $timeColumnId;

    /**
     * @var string
     */
    public $timeFormat;
    protected $_name = [
        'expression' => 'Expression',
        'isAccSum' => 'IsAccSum',
        'modelId' => 'ModelId',
        'timeColumnId' => 'TimeColumnId',
        'timeFormat' => 'TimeFormat',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->expression) {
            $res['Expression'] = $this->expression;
        }

        if (null !== $this->isAccSum) {
            $res['IsAccSum'] = $this->isAccSum;
        }

        if (null !== $this->modelId) {
            $res['ModelId'] = $this->modelId;
        }

        if (null !== $this->timeColumnId) {
            $res['TimeColumnId'] = $this->timeColumnId;
        }

        if (null !== $this->timeFormat) {
            $res['TimeFormat'] = $this->timeFormat;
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
        if (isset($map['Expression'])) {
            $model->expression = $map['Expression'];
        }

        if (isset($map['IsAccSum'])) {
            $model->isAccSum = $map['IsAccSum'];
        }

        if (isset($map['ModelId'])) {
            $model->modelId = $map['ModelId'];
        }

        if (isset($map['TimeColumnId'])) {
            $model->timeColumnId = $map['TimeColumnId'];
        }

        if (isset($map['TimeFormat'])) {
            $model->timeFormat = $map['TimeFormat'];
        }

        return $model;
    }
}
