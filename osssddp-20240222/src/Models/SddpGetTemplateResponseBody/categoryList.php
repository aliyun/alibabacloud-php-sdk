<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpGetTemplateResponseBody;

use AlibabaCloud\Dara\Model;

class categoryList extends Model
{
    /**
     * @var int
     */
    public $categoryType;

    /**
     * @var string
     */
    public $confidence;

    /**
     * @var string
     */
    public $description;

    /**
     * @var int
     */
    public $gmtModified;

    /**
     * @var int
     */
    public $id;

    /**
     * @var string
     */
    public $identificationRuleNames;

    /**
     * @var int
     */
    public $llmStatus;

    /**
     * @var string
     */
    public $name;

    /**
     * @var int
     */
    public $parentCategoryId;

    /**
     * @var int
     */
    public $riskLevelId;

    /**
     * @var int
     */
    public $status;
    protected $_name = [
        'categoryType' => 'CategoryType',
        'confidence' => 'Confidence',
        'description' => 'Description',
        'gmtModified' => 'GmtModified',
        'id' => 'Id',
        'identificationRuleNames' => 'IdentificationRuleNames',
        'llmStatus' => 'LlmStatus',
        'name' => 'Name',
        'parentCategoryId' => 'ParentCategoryId',
        'riskLevelId' => 'RiskLevelId',
        'status' => 'Status',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->categoryType) {
            $res['CategoryType'] = $this->categoryType;
        }

        if (null !== $this->confidence) {
            $res['Confidence'] = $this->confidence;
        }

        if (null !== $this->description) {
            $res['Description'] = $this->description;
        }

        if (null !== $this->gmtModified) {
            $res['GmtModified'] = $this->gmtModified;
        }

        if (null !== $this->id) {
            $res['Id'] = $this->id;
        }

        if (null !== $this->identificationRuleNames) {
            $res['IdentificationRuleNames'] = $this->identificationRuleNames;
        }

        if (null !== $this->llmStatus) {
            $res['LlmStatus'] = $this->llmStatus;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->parentCategoryId) {
            $res['ParentCategoryId'] = $this->parentCategoryId;
        }

        if (null !== $this->riskLevelId) {
            $res['RiskLevelId'] = $this->riskLevelId;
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
        if (isset($map['CategoryType'])) {
            $model->categoryType = $map['CategoryType'];
        }

        if (isset($map['Confidence'])) {
            $model->confidence = $map['Confidence'];
        }

        if (isset($map['Description'])) {
            $model->description = $map['Description'];
        }

        if (isset($map['GmtModified'])) {
            $model->gmtModified = $map['GmtModified'];
        }

        if (isset($map['Id'])) {
            $model->id = $map['Id'];
        }

        if (isset($map['IdentificationRuleNames'])) {
            $model->identificationRuleNames = $map['IdentificationRuleNames'];
        }

        if (isset($map['LlmStatus'])) {
            $model->llmStatus = $map['LlmStatus'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['ParentCategoryId'])) {
            $model->parentCategoryId = $map['ParentCategoryId'];
        }

        if (isset($map['RiskLevelId'])) {
            $model->riskLevelId = $map['RiskLevelId'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        return $model;
    }
}
