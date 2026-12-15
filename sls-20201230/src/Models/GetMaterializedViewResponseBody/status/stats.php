<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sls\V20201230\Models\GetMaterializedViewResponseBody\status;

use AlibabaCloud\Dara\Model;

class stats extends Model
{
    /**
     * @var int
     */
    public $hits;

    /**
     * @var string[]
     */
    public $queries;
    protected $_name = [
        'hits' => 'hits',
        'queries' => 'queries',
    ];

    public function validate()
    {
        if (\is_array($this->queries)) {
            Model::validateArray($this->queries);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->hits) {
            $res['hits'] = $this->hits;
        }

        if (null !== $this->queries) {
            if (\is_array($this->queries)) {
                $res['queries'] = [];
                $n1 = 0;
                foreach ($this->queries as $item1) {
                    $res['queries'][$n1] = $item1;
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
        if (isset($map['hits'])) {
            $model->hits = $map['hits'];
        }

        if (isset($map['queries'])) {
            if (!empty($map['queries'])) {
                $model->queries = [];
                $n1 = 0;
                foreach ($map['queries'] as $item1) {
                    $model->queries[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
