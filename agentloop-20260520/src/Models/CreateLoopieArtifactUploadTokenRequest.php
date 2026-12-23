<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentLoop\V20260520\Models;

use AlibabaCloud\Dara\Model;

class CreateLoopieArtifactUploadTokenRequest extends Model
{
    /**
     * @var string
     */
    public $artifactPath;

    /**
     * @var string
     */
    public $name;
    protected $_name = [
        'artifactPath' => 'artifactPath',
        'name' => 'name',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->artifactPath) {
            $res['artifactPath'] = $this->artifactPath;
        }

        if (null !== $this->name) {
            $res['name'] = $this->name;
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
        if (isset($map['artifactPath'])) {
            $model->artifactPath = $map['artifactPath'];
        }

        if (isset($map['name'])) {
            $model->name = $map['name'];
        }

        return $model;
    }
}
