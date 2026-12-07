<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentCore\V20260804\Models\GetAgentFilePreviewResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var string
     */
    public $content;

    /**
     * @var string
     */
    public $path;

    /**
     * @var bool
     */
    public $truncated;
    protected $_name = [
        'content' => 'content',
        'path' => 'path',
        'truncated' => 'truncated',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->content) {
            $res['content'] = $this->content;
        }

        if (null !== $this->path) {
            $res['path'] = $this->path;
        }

        if (null !== $this->truncated) {
            $res['truncated'] = $this->truncated;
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
        if (isset($map['content'])) {
            $model->content = $map['content'];
        }

        if (isset($map['path'])) {
            $model->path = $map['path'];
        }

        if (isset($map['truncated'])) {
            $model->truncated = $map['truncated'];
        }

        return $model;
    }
}
