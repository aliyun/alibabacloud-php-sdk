<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Cms\V20240330\Models\QueryEntityPortraitResponseBody\items;

class QueryEntityPortraitResponseBody extends Model
{
    /**
     * @var items[]
     */
    public $items;

    /**
     * @var mixed[]
     */
    public $rawChunks;

    /**
     * @var mixed[]
     */
    public $sourceFacts;

    /**
     * @var string
     */
    public $workspace;
    protected $_name = [
        'items' => 'items',
        'rawChunks' => 'rawChunks',
        'sourceFacts' => 'sourceFacts',
        'workspace' => 'workspace',
    ];

    public function validate()
    {
        if (\is_array($this->items)) {
            Model::validateArray($this->items);
        }
        if (\is_array($this->rawChunks)) {
            Model::validateArray($this->rawChunks);
        }
        if (\is_array($this->sourceFacts)) {
            Model::validateArray($this->sourceFacts);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->items) {
            if (\is_array($this->items)) {
                $res['items'] = [];
                $n1 = 0;
                foreach ($this->items as $item1) {
                    $res['items'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->rawChunks) {
            if (\is_array($this->rawChunks)) {
                $res['rawChunks'] = [];
                foreach ($this->rawChunks as $key1 => $value1) {
                    $res['rawChunks'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->sourceFacts) {
            if (\is_array($this->sourceFacts)) {
                $res['sourceFacts'] = [];
                foreach ($this->sourceFacts as $key1 => $value1) {
                    $res['sourceFacts'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->workspace) {
            $res['workspace'] = $this->workspace;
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
        if (isset($map['items'])) {
            if (!empty($map['items'])) {
                $model->items = [];
                $n1 = 0;
                foreach ($map['items'] as $item1) {
                    $model->items[$n1] = items::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['rawChunks'])) {
            if (!empty($map['rawChunks'])) {
                $model->rawChunks = [];
                foreach ($map['rawChunks'] as $key1 => $value1) {
                    $model->rawChunks[$key1] = $value1;
                }
            }
        }

        if (isset($map['sourceFacts'])) {
            if (!empty($map['sourceFacts'])) {
                $model->sourceFacts = [];
                foreach ($map['sourceFacts'] as $key1 => $value1) {
                    $model->sourceFacts[$key1] = $value1;
                }
            }
        }

        if (isset($map['workspace'])) {
            $model->workspace = $map['workspace'];
        }

        return $model;
    }
}
