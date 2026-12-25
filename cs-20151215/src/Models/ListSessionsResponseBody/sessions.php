<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\CS\V20151215\Models\ListSessionsResponseBody;

use AlibabaCloud\Dara\Model;

class sessions extends Model
{
    /**
     * @var mixed[]
     */
    public $abstract;

    /**
     * @var string
     */
    public $clusterId;

    /**
     * @var mixed[]
     */
    public $context;

    /**
     * @var string
     */
    public $createTime;

    /**
     * @var string
     */
    public $mode;

    /**
     * @var string
     */
    public $sessionId;

    /**
     * @var string
     */
    public $source;

    /**
     * @var string
     */
    public $title;

    /**
     * @var string
     */
    public $updateTime;
    protected $_name = [
        'abstract' => 'abstract',
        'clusterId' => 'cluster_id',
        'context' => 'context',
        'createTime' => 'create_time',
        'mode' => 'mode',
        'sessionId' => 'session_id',
        'source' => 'source',
        'title' => 'title',
        'updateTime' => 'update_time',
    ];

    public function validate()
    {
        if (\is_array($this->abstract)) {
            Model::validateArray($this->abstract);
        }
        if (\is_array($this->context)) {
            Model::validateArray($this->context);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->abstract) {
            if (\is_array($this->abstract)) {
                $res['abstract'] = [];
                foreach ($this->abstract as $key1 => $value1) {
                    $res['abstract'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->clusterId) {
            $res['cluster_id'] = $this->clusterId;
        }

        if (null !== $this->context) {
            if (\is_array($this->context)) {
                $res['context'] = [];
                foreach ($this->context as $key1 => $value1) {
                    $res['context'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->createTime) {
            $res['create_time'] = $this->createTime;
        }

        if (null !== $this->mode) {
            $res['mode'] = $this->mode;
        }

        if (null !== $this->sessionId) {
            $res['session_id'] = $this->sessionId;
        }

        if (null !== $this->source) {
            $res['source'] = $this->source;
        }

        if (null !== $this->title) {
            $res['title'] = $this->title;
        }

        if (null !== $this->updateTime) {
            $res['update_time'] = $this->updateTime;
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
        if (isset($map['abstract'])) {
            if (!empty($map['abstract'])) {
                $model->abstract = [];
                foreach ($map['abstract'] as $key1 => $value1) {
                    $model->abstract[$key1] = $value1;
                }
            }
        }

        if (isset($map['cluster_id'])) {
            $model->clusterId = $map['cluster_id'];
        }

        if (isset($map['context'])) {
            if (!empty($map['context'])) {
                $model->context = [];
                foreach ($map['context'] as $key1 => $value1) {
                    $model->context[$key1] = $value1;
                }
            }
        }

        if (isset($map['create_time'])) {
            $model->createTime = $map['create_time'];
        }

        if (isset($map['mode'])) {
            $model->mode = $map['mode'];
        }

        if (isset($map['session_id'])) {
            $model->sessionId = $map['session_id'];
        }

        if (isset($map['source'])) {
            $model->source = $map['source'];
        }

        if (isset($map['title'])) {
            $model->title = $map['title'];
        }

        if (isset($map['update_time'])) {
            $model->updateTime = $map['update_time'];
        }

        return $model;
    }
}
