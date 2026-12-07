<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentCore\V20260804\Models\BatchDeleteAgentFilesResponseBody\data;

use AlibabaCloud\Dara\Model;

class results extends Model
{
    /**
     * @var string
     */
    public $code;

    /**
     * @var string[]
     */
    public $failedPaths;

    /**
     * @var string
     */
    public $path;

    /**
     * @var string
     */
    public $status;
    protected $_name = [
        'code' => 'code',
        'failedPaths' => 'failedPaths',
        'path' => 'path',
        'status' => 'status',
    ];

    public function validate()
    {
        if (\is_array($this->failedPaths)) {
            Model::validateArray($this->failedPaths);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->code) {
            $res['code'] = $this->code;
        }

        if (null !== $this->failedPaths) {
            if (\is_array($this->failedPaths)) {
                $res['failedPaths'] = [];
                $n1 = 0;
                foreach ($this->failedPaths as $item1) {
                    $res['failedPaths'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->path) {
            $res['path'] = $this->path;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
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
        if (isset($map['code'])) {
            $model->code = $map['code'];
        }

        if (isset($map['failedPaths'])) {
            if (!empty($map['failedPaths'])) {
                $model->failedPaths = [];
                $n1 = 0;
                foreach ($map['failedPaths'] as $item1) {
                    $model->failedPaths[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['path'])) {
            $model->path = $map['path'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        return $model;
    }
}
