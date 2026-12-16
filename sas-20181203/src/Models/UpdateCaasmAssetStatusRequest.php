<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models;

use AlibabaCloud\Dara\Model;

class UpdateCaasmAssetStatusRequest extends Model
{
    /**
     * @var string
     */
    public $businessSystem;

    /**
     * @var int
     */
    public $category;

    /**
     * @var string
     */
    public $criteria;

    /**
     * @var string
     */
    public $exclusionReason;

    /**
     * @var bool
     */
    public $handleRelated;

    /**
     * @var int[]
     */
    public $idList;

    /**
     * @var string
     */
    public $lang;

    /**
     * @var string
     */
    public $ownerDepartment;

    /**
     * @var int[]
     */
    public $relatedIpAssetIdList;

    /**
     * @var string
     */
    public $status;
    protected $_name = [
        'businessSystem' => 'BusinessSystem',
        'category' => 'Category',
        'criteria' => 'Criteria',
        'exclusionReason' => 'ExclusionReason',
        'handleRelated' => 'HandleRelated',
        'idList' => 'IdList',
        'lang' => 'Lang',
        'ownerDepartment' => 'OwnerDepartment',
        'relatedIpAssetIdList' => 'RelatedIpAssetIdList',
        'status' => 'Status',
    ];

    public function validate()
    {
        if (\is_array($this->idList)) {
            Model::validateArray($this->idList);
        }
        if (\is_array($this->relatedIpAssetIdList)) {
            Model::validateArray($this->relatedIpAssetIdList);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->businessSystem) {
            $res['BusinessSystem'] = $this->businessSystem;
        }

        if (null !== $this->category) {
            $res['Category'] = $this->category;
        }

        if (null !== $this->criteria) {
            $res['Criteria'] = $this->criteria;
        }

        if (null !== $this->exclusionReason) {
            $res['ExclusionReason'] = $this->exclusionReason;
        }

        if (null !== $this->handleRelated) {
            $res['HandleRelated'] = $this->handleRelated;
        }

        if (null !== $this->idList) {
            if (\is_array($this->idList)) {
                $res['IdList'] = [];
                $n1 = 0;
                foreach ($this->idList as $item1) {
                    $res['IdList'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->lang) {
            $res['Lang'] = $this->lang;
        }

        if (null !== $this->ownerDepartment) {
            $res['OwnerDepartment'] = $this->ownerDepartment;
        }

        if (null !== $this->relatedIpAssetIdList) {
            if (\is_array($this->relatedIpAssetIdList)) {
                $res['RelatedIpAssetIdList'] = [];
                $n1 = 0;
                foreach ($this->relatedIpAssetIdList as $item1) {
                    $res['RelatedIpAssetIdList'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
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
        if (isset($map['BusinessSystem'])) {
            $model->businessSystem = $map['BusinessSystem'];
        }

        if (isset($map['Category'])) {
            $model->category = $map['Category'];
        }

        if (isset($map['Criteria'])) {
            $model->criteria = $map['Criteria'];
        }

        if (isset($map['ExclusionReason'])) {
            $model->exclusionReason = $map['ExclusionReason'];
        }

        if (isset($map['HandleRelated'])) {
            $model->handleRelated = $map['HandleRelated'];
        }

        if (isset($map['IdList'])) {
            if (!empty($map['IdList'])) {
                $model->idList = [];
                $n1 = 0;
                foreach ($map['IdList'] as $item1) {
                    $model->idList[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['Lang'])) {
            $model->lang = $map['Lang'];
        }

        if (isset($map['OwnerDepartment'])) {
            $model->ownerDepartment = $map['OwnerDepartment'];
        }

        if (isset($map['RelatedIpAssetIdList'])) {
            if (!empty($map['RelatedIpAssetIdList'])) {
                $model->relatedIpAssetIdList = [];
                $n1 = 0;
                foreach ($map['RelatedIpAssetIdList'] as $item1) {
                    $model->relatedIpAssetIdList[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        return $model;
    }
}
