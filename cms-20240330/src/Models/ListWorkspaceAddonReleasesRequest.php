<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class ListWorkspaceAddonReleasesRequest extends Model
{
    /**
     * @var string[]
     */
    public $addonName;

    /**
     * @var string
     */
    public $envType;

    /**
     * @var int
     */
    public $maxResults;

    /**
     * @var string
     */
    public $nextToken;
    protected $_name = [
        'addonName' => 'addonName',
        'envType' => 'envType',
        'maxResults' => 'maxResults',
        'nextToken' => 'nextToken',
    ];

    public function validate()
    {
        if (\is_array($this->addonName)) {
            Model::validateArray($this->addonName);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->addonName) {
            if (\is_array($this->addonName)) {
                $res['addonName'] = [];
                $n1 = 0;
                foreach ($this->addonName as $item1) {
                    $res['addonName'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->envType) {
            $res['envType'] = $this->envType;
        }

        if (null !== $this->maxResults) {
            $res['maxResults'] = $this->maxResults;
        }

        if (null !== $this->nextToken) {
            $res['nextToken'] = $this->nextToken;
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
        if (isset($map['addonName'])) {
            if (!empty($map['addonName'])) {
                $model->addonName = [];
                $n1 = 0;
                foreach ($map['addonName'] as $item1) {
                    $model->addonName[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['envType'])) {
            $model->envType = $map['envType'];
        }

        if (isset($map['maxResults'])) {
            $model->maxResults = $map['maxResults'];
        }

        if (isset($map['nextToken'])) {
            $model->nextToken = $map['nextToken'];
        }

        return $model;
    }
}
