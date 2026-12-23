<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\SubmitDerivedIndexRequest;

use AlibabaCloud\Dara\Model;

class command extends Model
{
    /**
     * @var int[]
     */
    public $derivedIndexIdList;

    /**
     * @var string
     */
    public $submitComment;
    protected $_name = [
        'derivedIndexIdList' => 'DerivedIndexIdList',
        'submitComment' => 'SubmitComment',
    ];

    public function validate()
    {
        if (\is_array($this->derivedIndexIdList)) {
            Model::validateArray($this->derivedIndexIdList);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->derivedIndexIdList) {
            if (\is_array($this->derivedIndexIdList)) {
                $res['DerivedIndexIdList'] = [];
                $n1 = 0;
                foreach ($this->derivedIndexIdList as $item1) {
                    $res['DerivedIndexIdList'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->submitComment) {
            $res['SubmitComment'] = $this->submitComment;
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
        if (isset($map['DerivedIndexIdList'])) {
            if (!empty($map['DerivedIndexIdList'])) {
                $model->derivedIndexIdList = [];
                $n1 = 0;
                foreach ($map['DerivedIndexIdList'] as $item1) {
                    $model->derivedIndexIdList[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['SubmitComment'])) {
            $model->submitComment = $map['SubmitComment'];
        }

        return $model;
    }
}
