<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpDetectOssObjectResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpDetectOssObjectResponseBody\result\sensitiveData;

class result extends Model
{
    /**
     * @var string
     */
    public $bucketName;

    /**
     * @var int
     */
    public $category;

    /**
     * @var int
     */
    public $fileCategoryCode;

    /**
     * @var string
     */
    public $fileMd5;

    /**
     * @var bool
     */
    public $isSensitive;

    /**
     * @var string
     */
    public $mimeType;

    /**
     * @var string
     */
    public $objectKey;

    /**
     * @var int
     */
    public $riskLevelId;

    /**
     * @var int
     */
    public $ruleCount;

    /**
     * @var int
     */
    public $sensitiveCount;

    /**
     * @var sensitiveData[]
     */
    public $sensitiveData;

    /**
     * @var int
     */
    public $size;

    /**
     * @var int
     */
    public $templateId;
    protected $_name = [
        'bucketName' => 'BucketName',
        'category' => 'Category',
        'fileCategoryCode' => 'FileCategoryCode',
        'fileMd5' => 'FileMd5',
        'isSensitive' => 'IsSensitive',
        'mimeType' => 'MimeType',
        'objectKey' => 'ObjectKey',
        'riskLevelId' => 'RiskLevelId',
        'ruleCount' => 'RuleCount',
        'sensitiveCount' => 'SensitiveCount',
        'sensitiveData' => 'SensitiveData',
        'size' => 'Size',
        'templateId' => 'TemplateId',
    ];

    public function validate()
    {
        if (\is_array($this->sensitiveData)) {
            Model::validateArray($this->sensitiveData);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->bucketName) {
            $res['BucketName'] = $this->bucketName;
        }

        if (null !== $this->category) {
            $res['Category'] = $this->category;
        }

        if (null !== $this->fileCategoryCode) {
            $res['FileCategoryCode'] = $this->fileCategoryCode;
        }

        if (null !== $this->fileMd5) {
            $res['FileMd5'] = $this->fileMd5;
        }

        if (null !== $this->isSensitive) {
            $res['IsSensitive'] = $this->isSensitive;
        }

        if (null !== $this->mimeType) {
            $res['MimeType'] = $this->mimeType;
        }

        if (null !== $this->objectKey) {
            $res['ObjectKey'] = $this->objectKey;
        }

        if (null !== $this->riskLevelId) {
            $res['RiskLevelId'] = $this->riskLevelId;
        }

        if (null !== $this->ruleCount) {
            $res['RuleCount'] = $this->ruleCount;
        }

        if (null !== $this->sensitiveCount) {
            $res['SensitiveCount'] = $this->sensitiveCount;
        }

        if (null !== $this->sensitiveData) {
            if (\is_array($this->sensitiveData)) {
                $res['SensitiveData'] = [];
                $n1 = 0;
                foreach ($this->sensitiveData as $item1) {
                    $res['SensitiveData'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->size) {
            $res['Size'] = $this->size;
        }

        if (null !== $this->templateId) {
            $res['TemplateId'] = $this->templateId;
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
        if (isset($map['BucketName'])) {
            $model->bucketName = $map['BucketName'];
        }

        if (isset($map['Category'])) {
            $model->category = $map['Category'];
        }

        if (isset($map['FileCategoryCode'])) {
            $model->fileCategoryCode = $map['FileCategoryCode'];
        }

        if (isset($map['FileMd5'])) {
            $model->fileMd5 = $map['FileMd5'];
        }

        if (isset($map['IsSensitive'])) {
            $model->isSensitive = $map['IsSensitive'];
        }

        if (isset($map['MimeType'])) {
            $model->mimeType = $map['MimeType'];
        }

        if (isset($map['ObjectKey'])) {
            $model->objectKey = $map['ObjectKey'];
        }

        if (isset($map['RiskLevelId'])) {
            $model->riskLevelId = $map['RiskLevelId'];
        }

        if (isset($map['RuleCount'])) {
            $model->ruleCount = $map['RuleCount'];
        }

        if (isset($map['SensitiveCount'])) {
            $model->sensitiveCount = $map['SensitiveCount'];
        }

        if (isset($map['SensitiveData'])) {
            if (!empty($map['SensitiveData'])) {
                $model->sensitiveData = [];
                $n1 = 0;
                foreach ($map['SensitiveData'] as $item1) {
                    $model->sensitiveData[$n1] = sensitiveData::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Size'])) {
            $model->size = $map['Size'];
        }

        if (isset($map['TemplateId'])) {
            $model->templateId = $map['TemplateId'];
        }

        return $model;
    }
}
