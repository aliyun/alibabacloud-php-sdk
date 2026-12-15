<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models;

use AlibabaCloud\Dara\Model;

class BrandKnowledgeWebsiteTask extends Model
{
    /**
     * @var BrandKnowledgeProfileAnalysis
     */
    public $analysis;

    /**
     * @var string
     */
    public $analysisStatus;

    /**
     * @var string
     */
    public $brandName;

    /**
     * @var string
     */
    public $captureScope;

    /**
     * @var string
     */
    public $deadlineAt;

    /**
     * @var string
     */
    public $description;

    /**
     * @var string
     */
    public $errorCode;

    /**
     * @var string
     */
    public $errorMessage;

    /**
     * @var BrandKnowledgeProfileEvidence[]
     */
    public $evidence;

    /**
     * @var string[]
     */
    public $identifierList;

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
    public $latestAnalysisStatus;

    /**
     * @var string
     */
    public $latestFetchStatus;

    /**
     * @var string
     */
    public $latestImportStatus;

    /**
     * @var BrandKnowledgeWebsitePage[]
     */
    public $pages;

    /**
     * @var string
     */
    public $phase;

    /**
     * @var bool
     */
    public $platformFallback;

    /**
     * @var string
     */
    public $refreshMaterialId;

    /**
     * @var string
     */
    public $researchJson;

    /**
     * @var string
     */
    public $researchReason;

    /**
     * @var string
     */
    public $researchStatus;

    /**
     * @var string
     */
    public $sourceDomainType;

    /**
     * @var string
     */
    public $sourceUrl;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $taskId;
    protected $_name = [
        'analysis' => 'Analysis',
        'analysisStatus' => 'AnalysisStatus',
        'brandName' => 'BrandName',
        'captureScope' => 'CaptureScope',
        'deadlineAt' => 'DeadlineAt',
        'description' => 'Description',
        'errorCode' => 'ErrorCode',
        'errorMessage' => 'ErrorMessage',
        'evidence' => 'Evidence',
        'identifierList' => 'IdentifierList',
        'importStatus' => 'ImportStatus',
        'knowledgeBaseId' => 'KnowledgeBaseId',
        'latestAnalysisStatus' => 'LatestAnalysisStatus',
        'latestFetchStatus' => 'LatestFetchStatus',
        'latestImportStatus' => 'LatestImportStatus',
        'pages' => 'Pages',
        'phase' => 'Phase',
        'platformFallback' => 'PlatformFallback',
        'refreshMaterialId' => 'RefreshMaterialId',
        'researchJson' => 'ResearchJson',
        'researchReason' => 'ResearchReason',
        'researchStatus' => 'ResearchStatus',
        'sourceDomainType' => 'SourceDomainType',
        'sourceUrl' => 'SourceUrl',
        'status' => 'Status',
        'taskId' => 'TaskId',
    ];

    public function validate()
    {
        if (null !== $this->analysis) {
            $this->analysis->validate();
        }
        if (\is_array($this->evidence)) {
            Model::validateArray($this->evidence);
        }
        if (\is_array($this->identifierList)) {
            Model::validateArray($this->identifierList);
        }
        if (\is_array($this->pages)) {
            Model::validateArray($this->pages);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->analysis) {
            $res['Analysis'] = null !== $this->analysis ? $this->analysis->toArray($noStream) : $this->analysis;
        }

        if (null !== $this->analysisStatus) {
            $res['AnalysisStatus'] = $this->analysisStatus;
        }

        if (null !== $this->brandName) {
            $res['BrandName'] = $this->brandName;
        }

        if (null !== $this->captureScope) {
            $res['CaptureScope'] = $this->captureScope;
        }

        if (null !== $this->deadlineAt) {
            $res['DeadlineAt'] = $this->deadlineAt;
        }

        if (null !== $this->description) {
            $res['Description'] = $this->description;
        }

        if (null !== $this->errorCode) {
            $res['ErrorCode'] = $this->errorCode;
        }

        if (null !== $this->errorMessage) {
            $res['ErrorMessage'] = $this->errorMessage;
        }

        if (null !== $this->evidence) {
            if (\is_array($this->evidence)) {
                $res['Evidence'] = [];
                $n1 = 0;
                foreach ($this->evidence as $item1) {
                    $res['Evidence'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->identifierList) {
            if (\is_array($this->identifierList)) {
                $res['IdentifierList'] = [];
                $n1 = 0;
                foreach ($this->identifierList as $item1) {
                    $res['IdentifierList'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->importStatus) {
            $res['ImportStatus'] = $this->importStatus;
        }

        if (null !== $this->knowledgeBaseId) {
            $res['KnowledgeBaseId'] = $this->knowledgeBaseId;
        }

        if (null !== $this->latestAnalysisStatus) {
            $res['LatestAnalysisStatus'] = $this->latestAnalysisStatus;
        }

        if (null !== $this->latestFetchStatus) {
            $res['LatestFetchStatus'] = $this->latestFetchStatus;
        }

        if (null !== $this->latestImportStatus) {
            $res['LatestImportStatus'] = $this->latestImportStatus;
        }

        if (null !== $this->pages) {
            if (\is_array($this->pages)) {
                $res['Pages'] = [];
                $n1 = 0;
                foreach ($this->pages as $item1) {
                    $res['Pages'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->phase) {
            $res['Phase'] = $this->phase;
        }

        if (null !== $this->platformFallback) {
            $res['PlatformFallback'] = $this->platformFallback;
        }

        if (null !== $this->refreshMaterialId) {
            $res['RefreshMaterialId'] = $this->refreshMaterialId;
        }

        if (null !== $this->researchJson) {
            $res['ResearchJson'] = $this->researchJson;
        }

        if (null !== $this->researchReason) {
            $res['ResearchReason'] = $this->researchReason;
        }

        if (null !== $this->researchStatus) {
            $res['ResearchStatus'] = $this->researchStatus;
        }

        if (null !== $this->sourceDomainType) {
            $res['SourceDomainType'] = $this->sourceDomainType;
        }

        if (null !== $this->sourceUrl) {
            $res['SourceUrl'] = $this->sourceUrl;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->taskId) {
            $res['TaskId'] = $this->taskId;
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
        if (isset($map['Analysis'])) {
            $model->analysis = BrandKnowledgeProfileAnalysis::fromMap($map['Analysis']);
        }

        if (isset($map['AnalysisStatus'])) {
            $model->analysisStatus = $map['AnalysisStatus'];
        }

        if (isset($map['BrandName'])) {
            $model->brandName = $map['BrandName'];
        }

        if (isset($map['CaptureScope'])) {
            $model->captureScope = $map['CaptureScope'];
        }

        if (isset($map['DeadlineAt'])) {
            $model->deadlineAt = $map['DeadlineAt'];
        }

        if (isset($map['Description'])) {
            $model->description = $map['Description'];
        }

        if (isset($map['ErrorCode'])) {
            $model->errorCode = $map['ErrorCode'];
        }

        if (isset($map['ErrorMessage'])) {
            $model->errorMessage = $map['ErrorMessage'];
        }

        if (isset($map['Evidence'])) {
            if (!empty($map['Evidence'])) {
                $model->evidence = [];
                $n1 = 0;
                foreach ($map['Evidence'] as $item1) {
                    $model->evidence[$n1] = BrandKnowledgeProfileEvidence::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['IdentifierList'])) {
            if (!empty($map['IdentifierList'])) {
                $model->identifierList = [];
                $n1 = 0;
                foreach ($map['IdentifierList'] as $item1) {
                    $model->identifierList[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['ImportStatus'])) {
            $model->importStatus = $map['ImportStatus'];
        }

        if (isset($map['KnowledgeBaseId'])) {
            $model->knowledgeBaseId = $map['KnowledgeBaseId'];
        }

        if (isset($map['LatestAnalysisStatus'])) {
            $model->latestAnalysisStatus = $map['LatestAnalysisStatus'];
        }

        if (isset($map['LatestFetchStatus'])) {
            $model->latestFetchStatus = $map['LatestFetchStatus'];
        }

        if (isset($map['LatestImportStatus'])) {
            $model->latestImportStatus = $map['LatestImportStatus'];
        }

        if (isset($map['Pages'])) {
            if (!empty($map['Pages'])) {
                $model->pages = [];
                $n1 = 0;
                foreach ($map['Pages'] as $item1) {
                    $model->pages[$n1] = BrandKnowledgeWebsitePage::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Phase'])) {
            $model->phase = $map['Phase'];
        }

        if (isset($map['PlatformFallback'])) {
            $model->platformFallback = $map['PlatformFallback'];
        }

        if (isset($map['RefreshMaterialId'])) {
            $model->refreshMaterialId = $map['RefreshMaterialId'];
        }

        if (isset($map['ResearchJson'])) {
            $model->researchJson = $map['ResearchJson'];
        }

        if (isset($map['ResearchReason'])) {
            $model->researchReason = $map['ResearchReason'];
        }

        if (isset($map['ResearchStatus'])) {
            $model->researchStatus = $map['ResearchStatus'];
        }

        if (isset($map['SourceDomainType'])) {
            $model->sourceDomainType = $map['SourceDomainType'];
        }

        if (isset($map['SourceUrl'])) {
            $model->sourceUrl = $map['SourceUrl'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['TaskId'])) {
            $model->taskId = $map['TaskId'];
        }

        return $model;
    }
}
