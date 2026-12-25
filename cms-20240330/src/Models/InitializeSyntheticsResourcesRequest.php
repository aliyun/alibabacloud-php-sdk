<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class InitializeSyntheticsResourcesRequest extends Model
{
    /**
     * @var string
     */
    public $workspace;

    /**
     * @var string
     */
    public $workspaceRegion;
    protected $_name = [
        'workspace' => 'workspace',
        'workspaceRegion' => 'workspaceRegion',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->workspace) {
            $res['workspace'] = $this->workspace;
        }

        if (null !== $this->workspaceRegion) {
            $res['workspaceRegion'] = $this->workspaceRegion;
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
        if (isset($map['workspace'])) {
            $model->workspace = $map['workspace'];
        }

        if (isset($map['workspaceRegion'])) {
            $model->workspaceRegion = $map['workspaceRegion'];
        }

        return $model;
    }
}
