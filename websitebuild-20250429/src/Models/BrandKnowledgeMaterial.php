<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models;

use AlibabaCloud\Dara\Model;

class BrandKnowledgeMaterial extends Model
{
    /**
     * @var string
     */
    public $currentDocumentId;

    /**
     * @var bool
     */
    public $enabled;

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
    public $knowledgeBaseId;

    /**
     * @var string
     */
    public $materialId;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $pendingDocumentId;

    /**
     * @var string
     */
    public $sourceType;

    /**
     * @var string
     */
    public $sourceUrl;

    /**
     * @var string
     */
    public $status;

    /**
     * @var int
     */
    public $version;

    /**
     * @var string
     */
    public $websiteId;
    protected $_name = [
        'currentDocumentId' => 'CurrentDocumentId',
        'enabled' => 'Enabled',
        'importErrorMessage' => 'ImportErrorMessage',
        'importStatus' => 'ImportStatus',
        'knowledgeBaseId' => 'KnowledgeBaseId',
        'materialId' => 'MaterialId',
        'name' => 'Name',
        'pendingDocumentId' => 'PendingDocumentId',
        'sourceType' => 'SourceType',
        'sourceUrl' => 'SourceUrl',
        'status' => 'Status',
        'version' => 'Version',
        'websiteId' => 'WebsiteId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->currentDocumentId) {
            $res['CurrentDocumentId'] = $this->currentDocumentId;
        }

        if (null !== $this->enabled) {
            $res['Enabled'] = $this->enabled;
        }

        if (null !== $this->importErrorMessage) {
            $res['ImportErrorMessage'] = $this->importErrorMessage;
        }

        if (null !== $this->importStatus) {
            $res['ImportStatus'] = $this->importStatus;
        }

        if (null !== $this->knowledgeBaseId) {
            $res['KnowledgeBaseId'] = $this->knowledgeBaseId;
        }

        if (null !== $this->materialId) {
            $res['MaterialId'] = $this->materialId;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->pendingDocumentId) {
            $res['PendingDocumentId'] = $this->pendingDocumentId;
        }

        if (null !== $this->sourceType) {
            $res['SourceType'] = $this->sourceType;
        }

        if (null !== $this->sourceUrl) {
            $res['SourceUrl'] = $this->sourceUrl;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->version) {
            $res['Version'] = $this->version;
        }

        if (null !== $this->websiteId) {
            $res['WebsiteId'] = $this->websiteId;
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
        if (isset($map['CurrentDocumentId'])) {
            $model->currentDocumentId = $map['CurrentDocumentId'];
        }

        if (isset($map['Enabled'])) {
            $model->enabled = $map['Enabled'];
        }

        if (isset($map['ImportErrorMessage'])) {
            $model->importErrorMessage = $map['ImportErrorMessage'];
        }

        if (isset($map['ImportStatus'])) {
            $model->importStatus = $map['ImportStatus'];
        }

        if (isset($map['KnowledgeBaseId'])) {
            $model->knowledgeBaseId = $map['KnowledgeBaseId'];
        }

        if (isset($map['MaterialId'])) {
            $model->materialId = $map['MaterialId'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['PendingDocumentId'])) {
            $model->pendingDocumentId = $map['PendingDocumentId'];
        }

        if (isset($map['SourceType'])) {
            $model->sourceType = $map['SourceType'];
        }

        if (isset($map['SourceUrl'])) {
            $model->sourceUrl = $map['SourceUrl'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['Version'])) {
            $model->version = $map['Version'];
        }

        if (isset($map['WebsiteId'])) {
            $model->websiteId = $map['WebsiteId'];
        }

        return $model;
    }
}
