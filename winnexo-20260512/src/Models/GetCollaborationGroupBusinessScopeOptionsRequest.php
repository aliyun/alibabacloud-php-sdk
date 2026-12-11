<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WinNexo\V20260512\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\WinNexo\V20260512\Models\GetCollaborationGroupBusinessScopeOptionsRequest\directRelations;

class GetCollaborationGroupBusinessScopeOptionsRequest extends Model
{
    /**
     * @var string
     */
    public $appToken;

    /**
     * @var string
     */
    public $collaborationGroupId;

    /**
     * @var string
     */
    public $coreObjectType;

    /**
     * @var directRelations[]
     */
    public $directRelations;

    /**
     * @var string
     */
    public $graphName;

    /**
     * @var bool
     */
    public $includeAttributeOptions;

    /**
     * @var string
     */
    public $opsUserCode;

    /**
     * @var string
     */
    public $opsUserId;

    /**
     * @var string
     */
    public $tenantId;
    protected $_name = [
        'appToken' => 'appToken',
        'collaborationGroupId' => 'collaborationGroupId',
        'coreObjectType' => 'coreObjectType',
        'directRelations' => 'directRelations',
        'graphName' => 'graphName',
        'includeAttributeOptions' => 'includeAttributeOptions',
        'opsUserCode' => 'opsUserCode',
        'opsUserId' => 'opsUserId',
        'tenantId' => 'tenantId',
    ];

    public function validate()
    {
        if (\is_array($this->directRelations)) {
            Model::validateArray($this->directRelations);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->appToken) {
            $res['appToken'] = $this->appToken;
        }

        if (null !== $this->collaborationGroupId) {
            $res['collaborationGroupId'] = $this->collaborationGroupId;
        }

        if (null !== $this->coreObjectType) {
            $res['coreObjectType'] = $this->coreObjectType;
        }

        if (null !== $this->directRelations) {
            if (\is_array($this->directRelations)) {
                $res['directRelations'] = [];
                $n1 = 0;
                foreach ($this->directRelations as $item1) {
                    $res['directRelations'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->graphName) {
            $res['graphName'] = $this->graphName;
        }

        if (null !== $this->includeAttributeOptions) {
            $res['includeAttributeOptions'] = $this->includeAttributeOptions;
        }

        if (null !== $this->opsUserCode) {
            $res['opsUserCode'] = $this->opsUserCode;
        }

        if (null !== $this->opsUserId) {
            $res['opsUserId'] = $this->opsUserId;
        }

        if (null !== $this->tenantId) {
            $res['tenantId'] = $this->tenantId;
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
        if (isset($map['appToken'])) {
            $model->appToken = $map['appToken'];
        }

        if (isset($map['collaborationGroupId'])) {
            $model->collaborationGroupId = $map['collaborationGroupId'];
        }

        if (isset($map['coreObjectType'])) {
            $model->coreObjectType = $map['coreObjectType'];
        }

        if (isset($map['directRelations'])) {
            if (!empty($map['directRelations'])) {
                $model->directRelations = [];
                $n1 = 0;
                foreach ($map['directRelations'] as $item1) {
                    $model->directRelations[$n1] = directRelations::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['graphName'])) {
            $model->graphName = $map['graphName'];
        }

        if (isset($map['includeAttributeOptions'])) {
            $model->includeAttributeOptions = $map['includeAttributeOptions'];
        }

        if (isset($map['opsUserCode'])) {
            $model->opsUserCode = $map['opsUserCode'];
        }

        if (isset($map['opsUserId'])) {
            $model->opsUserId = $map['opsUserId'];
        }

        if (isset($map['tenantId'])) {
            $model->tenantId = $map['tenantId'];
        }

        return $model;
    }
}
