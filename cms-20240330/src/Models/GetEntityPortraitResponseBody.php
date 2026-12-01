<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetEntityPortraitResponseBody\sections;

class GetEntityPortraitResponseBody extends Model
{
    /**
     * @var string
     */
    public $entityId;

    /**
     * @var string
     */
    public $entityType;

    /**
     * @var sections[]
     */
    public $sections;

    /**
     * @var string
     */
    public $workspace;
    protected $_name = [
        'entityId' => 'entityId',
        'entityType' => 'entityType',
        'sections' => 'sections',
        'workspace' => 'workspace',
    ];

    public function validate()
    {
        if (\is_array($this->sections)) {
            Model::validateArray($this->sections);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->entityId) {
            $res['entityId'] = $this->entityId;
        }

        if (null !== $this->entityType) {
            $res['entityType'] = $this->entityType;
        }

        if (null !== $this->sections) {
            if (\is_array($this->sections)) {
                $res['sections'] = [];
                $n1 = 0;
                foreach ($this->sections as $item1) {
                    $res['sections'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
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
        if (isset($map['entityId'])) {
            $model->entityId = $map['entityId'];
        }

        if (isset($map['entityType'])) {
            $model->entityType = $map['entityType'];
        }

        if (isset($map['sections'])) {
            if (!empty($map['sections'])) {
                $model->sections = [];
                $n1 = 0;
                foreach ($map['sections'] as $item1) {
                    $model->sections[$n1] = sections::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['workspace'])) {
            $model->workspace = $map['workspace'];
        }

        return $model;
    }
}
