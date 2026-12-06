<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models;

use AlibabaCloud\Dara\Model;

class BrandKnowledgeWebsitePage extends Model
{
    /**
     * @var string
     */
    public $capturedAt;

    /**
     * @var string
     */
    public $errorMessage;

    /**
     * @var string
     */
    public $existingMaterialId;

    /**
     * @var string
     */
    public $finalUrl;

    /**
     * @var string
     */
    public $importErrorCode;

    /**
     * @var string
     */
    public $importErrorMessage;

    /**
     * @var string
     */
    public $importStatus;

    /**
     * @var string
     */
    public $pageId;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $title;

    /**
     * @var string
     */
    public $url;
    protected $_name = [
        'capturedAt' => 'CapturedAt',
        'errorMessage' => 'ErrorMessage',
        'existingMaterialId' => 'ExistingMaterialId',
        'finalUrl' => 'FinalUrl',
        'importErrorCode' => 'ImportErrorCode',
        'importErrorMessage' => 'ImportErrorMessage',
        'importStatus' => 'ImportStatus',
        'pageId' => 'PageId',
        'status' => 'Status',
        'title' => 'Title',
        'url' => 'Url',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->capturedAt) {
            $res['CapturedAt'] = $this->capturedAt;
        }

        if (null !== $this->errorMessage) {
            $res['ErrorMessage'] = $this->errorMessage;
        }

        if (null !== $this->existingMaterialId) {
            $res['ExistingMaterialId'] = $this->existingMaterialId;
        }

        if (null !== $this->finalUrl) {
            $res['FinalUrl'] = $this->finalUrl;
        }

        if (null !== $this->importErrorCode) {
            $res['ImportErrorCode'] = $this->importErrorCode;
        }

        if (null !== $this->importErrorMessage) {
            $res['ImportErrorMessage'] = $this->importErrorMessage;
        }

        if (null !== $this->importStatus) {
            $res['ImportStatus'] = $this->importStatus;
        }

        if (null !== $this->pageId) {
            $res['PageId'] = $this->pageId;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->title) {
            $res['Title'] = $this->title;
        }

        if (null !== $this->url) {
            $res['Url'] = $this->url;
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
        if (isset($map['CapturedAt'])) {
            $model->capturedAt = $map['CapturedAt'];
        }

        if (isset($map['ErrorMessage'])) {
            $model->errorMessage = $map['ErrorMessage'];
        }

        if (isset($map['ExistingMaterialId'])) {
            $model->existingMaterialId = $map['ExistingMaterialId'];
        }

        if (isset($map['FinalUrl'])) {
            $model->finalUrl = $map['FinalUrl'];
        }

        if (isset($map['ImportErrorCode'])) {
            $model->importErrorCode = $map['ImportErrorCode'];
        }

        if (isset($map['ImportErrorMessage'])) {
            $model->importErrorMessage = $map['ImportErrorMessage'];
        }

        if (isset($map['ImportStatus'])) {
            $model->importStatus = $map['ImportStatus'];
        }

        if (isset($map['PageId'])) {
            $model->pageId = $map['PageId'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['Title'])) {
            $model->title = $map['Title'];
        }

        if (isset($map['Url'])) {
            $model->url = $map['Url'];
        }

        return $model;
    }
}
