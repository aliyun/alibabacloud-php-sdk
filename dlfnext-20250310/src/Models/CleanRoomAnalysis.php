<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\DlfNext\V20250310\Models;

use AlibabaCloud\Dara\Model;

class CleanRoomAnalysis extends Model
{
    /**
     * @var string
     */
    public $analysisId;

    /**
     * @var string
     */
    public $approvalStatus;

    /**
     * @var string
     */
    public $cleanRoomId;

    /**
     * @var string
     */
    public $content;

    /**
     * @var string
     */
    public $contentSha256;

    /**
     * @var int
     */
    public $createdAt;

    /**
     * @var string
     */
    public $createdBy;

    /**
     * @var int
     */
    public $latestRevision;

    /**
     * @var string
     */
    public $name;

    /**
     * @var CleanRoomAnalysisOutput[]
     */
    public $outputs;

    /**
     * @var CleanRoomAnalysisParameter[]
     */
    public $parameters;

    /**
     * @var string[]
     */
    public $referencedAssets;

    /**
     * @var CleanRoomReview[]
     */
    public $reviews;

    /**
     * @var string
     */
    public $runnerAlias;

    /**
     * @var string
     */
    public $runtimeType;

    /**
     * @var string
     */
    public $type;

    /**
     * @var int
     */
    public $updatedAt;

    /**
     * @var string
     */
    public $updatedBy;

    /**
     * @var string
     */
    public $uploaderAlias;
    protected $_name = [
        'analysisId' => 'analysisId',
        'approvalStatus' => 'approvalStatus',
        'cleanRoomId' => 'cleanRoomId',
        'content' => 'content',
        'contentSha256' => 'contentSha256',
        'createdAt' => 'createdAt',
        'createdBy' => 'createdBy',
        'latestRevision' => 'latestRevision',
        'name' => 'name',
        'outputs' => 'outputs',
        'parameters' => 'parameters',
        'referencedAssets' => 'referencedAssets',
        'reviews' => 'reviews',
        'runnerAlias' => 'runnerAlias',
        'runtimeType' => 'runtimeType',
        'type' => 'type',
        'updatedAt' => 'updatedAt',
        'updatedBy' => 'updatedBy',
        'uploaderAlias' => 'uploaderAlias',
    ];

    public function validate()
    {
        if (\is_array($this->outputs)) {
            Model::validateArray($this->outputs);
        }
        if (\is_array($this->parameters)) {
            Model::validateArray($this->parameters);
        }
        if (\is_array($this->referencedAssets)) {
            Model::validateArray($this->referencedAssets);
        }
        if (\is_array($this->reviews)) {
            Model::validateArray($this->reviews);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->analysisId) {
            $res['analysisId'] = $this->analysisId;
        }

        if (null !== $this->approvalStatus) {
            $res['approvalStatus'] = $this->approvalStatus;
        }

        if (null !== $this->cleanRoomId) {
            $res['cleanRoomId'] = $this->cleanRoomId;
        }

        if (null !== $this->content) {
            $res['content'] = $this->content;
        }

        if (null !== $this->contentSha256) {
            $res['contentSha256'] = $this->contentSha256;
        }

        if (null !== $this->createdAt) {
            $res['createdAt'] = $this->createdAt;
        }

        if (null !== $this->createdBy) {
            $res['createdBy'] = $this->createdBy;
        }

        if (null !== $this->latestRevision) {
            $res['latestRevision'] = $this->latestRevision;
        }

        if (null !== $this->name) {
            $res['name'] = $this->name;
        }

        if (null !== $this->outputs) {
            if (\is_array($this->outputs)) {
                $res['outputs'] = [];
                $n1 = 0;
                foreach ($this->outputs as $item1) {
                    $res['outputs'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->parameters) {
            if (\is_array($this->parameters)) {
                $res['parameters'] = [];
                $n1 = 0;
                foreach ($this->parameters as $item1) {
                    $res['parameters'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->referencedAssets) {
            if (\is_array($this->referencedAssets)) {
                $res['referencedAssets'] = [];
                $n1 = 0;
                foreach ($this->referencedAssets as $item1) {
                    $res['referencedAssets'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->reviews) {
            if (\is_array($this->reviews)) {
                $res['reviews'] = [];
                $n1 = 0;
                foreach ($this->reviews as $item1) {
                    $res['reviews'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->runnerAlias) {
            $res['runnerAlias'] = $this->runnerAlias;
        }

        if (null !== $this->runtimeType) {
            $res['runtimeType'] = $this->runtimeType;
        }

        if (null !== $this->type) {
            $res['type'] = $this->type;
        }

        if (null !== $this->updatedAt) {
            $res['updatedAt'] = $this->updatedAt;
        }

        if (null !== $this->updatedBy) {
            $res['updatedBy'] = $this->updatedBy;
        }

        if (null !== $this->uploaderAlias) {
            $res['uploaderAlias'] = $this->uploaderAlias;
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
        if (isset($map['analysisId'])) {
            $model->analysisId = $map['analysisId'];
        }

        if (isset($map['approvalStatus'])) {
            $model->approvalStatus = $map['approvalStatus'];
        }

        if (isset($map['cleanRoomId'])) {
            $model->cleanRoomId = $map['cleanRoomId'];
        }

        if (isset($map['content'])) {
            $model->content = $map['content'];
        }

        if (isset($map['contentSha256'])) {
            $model->contentSha256 = $map['contentSha256'];
        }

        if (isset($map['createdAt'])) {
            $model->createdAt = $map['createdAt'];
        }

        if (isset($map['createdBy'])) {
            $model->createdBy = $map['createdBy'];
        }

        if (isset($map['latestRevision'])) {
            $model->latestRevision = $map['latestRevision'];
        }

        if (isset($map['name'])) {
            $model->name = $map['name'];
        }

        if (isset($map['outputs'])) {
            if (!empty($map['outputs'])) {
                $model->outputs = [];
                $n1 = 0;
                foreach ($map['outputs'] as $item1) {
                    $model->outputs[$n1] = CleanRoomAnalysisOutput::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['parameters'])) {
            if (!empty($map['parameters'])) {
                $model->parameters = [];
                $n1 = 0;
                foreach ($map['parameters'] as $item1) {
                    $model->parameters[$n1] = CleanRoomAnalysisParameter::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['referencedAssets'])) {
            if (!empty($map['referencedAssets'])) {
                $model->referencedAssets = [];
                $n1 = 0;
                foreach ($map['referencedAssets'] as $item1) {
                    $model->referencedAssets[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['reviews'])) {
            if (!empty($map['reviews'])) {
                $model->reviews = [];
                $n1 = 0;
                foreach ($map['reviews'] as $item1) {
                    $model->reviews[$n1] = CleanRoomReview::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['runnerAlias'])) {
            $model->runnerAlias = $map['runnerAlias'];
        }

        if (isset($map['runtimeType'])) {
            $model->runtimeType = $map['runtimeType'];
        }

        if (isset($map['type'])) {
            $model->type = $map['type'];
        }

        if (isset($map['updatedAt'])) {
            $model->updatedAt = $map['updatedAt'];
        }

        if (isset($map['updatedBy'])) {
            $model->updatedBy = $map['updatedBy'];
        }

        if (isset($map['uploaderAlias'])) {
            $model->uploaderAlias = $map['uploaderAlias'];
        }

        return $model;
    }
}
