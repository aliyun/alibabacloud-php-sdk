<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentCore\V20260804\Models\SearchKnowledgeBaseRequest\body;

use AlibabaCloud\Dara\Model;

class tags extends Model
{
    /**
     * @var string[]
     */
    public $andAll;

    /**
     * @var string[]
     */
    public $orAll;
    protected $_name = [
        'andAll' => 'andAll',
        'orAll' => 'orAll',
    ];

    public function validate()
    {
        if (\is_array($this->andAll)) {
            Model::validateArray($this->andAll);
        }
        if (\is_array($this->orAll)) {
            Model::validateArray($this->orAll);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->andAll) {
            if (\is_array($this->andAll)) {
                $res['andAll'] = [];
                $n1 = 0;
                foreach ($this->andAll as $item1) {
                    $res['andAll'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->orAll) {
            if (\is_array($this->orAll)) {
                $res['orAll'] = [];
                $n1 = 0;
                foreach ($this->orAll as $item1) {
                    $res['orAll'][$n1] = $item1;
                    ++$n1;
                }
            }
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
        if (isset($map['andAll'])) {
            if (!empty($map['andAll'])) {
                $model->andAll = [];
                $n1 = 0;
                foreach ($map['andAll'] as $item1) {
                    $model->andAll[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['orAll'])) {
            if (!empty($map['orAll'])) {
                $model->orAll = [];
                $n1 = 0;
                foreach ($map['orAll'] as $item1) {
                    $model->orAll[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
