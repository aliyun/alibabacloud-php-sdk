<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models;

use AlibabaCloud\Dara\Model;

class ContentPlanTopic extends Model
{
    /**
     * @var string
     */
    public $articleConversationId;

    /**
     * @var string
     */
    public $articleId;

    /**
     * @var string
     */
    public $articleStatus;

    /**
     * @var string
     */
    public $deliveryMode;

    /**
     * @var string[]
     */
    public $diagnosisReferences;

    /**
     * @var string
     */
    public $direction;

    /**
     * @var string
     */
    public $failReason;

    /**
     * @var bool
     */
    public $needsAttention;

    /**
     * @var string
     */
    public $originType;

    /**
     * @var string
     */
    public $planId;

    /**
     * @var string
     */
    public $plannedWebsiteId;

    /**
     * @var string
     */
    public $projectId;

    /**
     * @var string
     */
    public $rationale;

    /**
     * @var string[]
     */
    public $recommendedChannels;

    /**
     * @var string
     */
    public $scheduledAt;

    /**
     * @var string
     */
    public $skipReason;

    /**
     * @var string
     */
    public $socialStatus;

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
    public $topicId;

    /**
     * @var string
     */
    public $websiteDraftId;

    /**
     * @var int
     */
    public $websiteDraftVersion;

    /**
     * @var string
     */
    public $websiteId;

    /**
     * @var string
     */
    public $websiteStatus;

    /**
     * @var string
     */
    public $writingDirection;
    protected $_name = [
        'articleConversationId' => 'ArticleConversationId',
        'articleId' => 'ArticleId',
        'articleStatus' => 'ArticleStatus',
        'deliveryMode' => 'DeliveryMode',
        'diagnosisReferences' => 'DiagnosisReferences',
        'direction' => 'Direction',
        'failReason' => 'FailReason',
        'needsAttention' => 'NeedsAttention',
        'originType' => 'OriginType',
        'planId' => 'PlanId',
        'plannedWebsiteId' => 'PlannedWebsiteId',
        'projectId' => 'ProjectId',
        'rationale' => 'Rationale',
        'recommendedChannels' => 'RecommendedChannels',
        'scheduledAt' => 'ScheduledAt',
        'skipReason' => 'SkipReason',
        'socialStatus' => 'SocialStatus',
        'status' => 'Status',
        'title' => 'Title',
        'topicId' => 'TopicId',
        'websiteDraftId' => 'WebsiteDraftId',
        'websiteDraftVersion' => 'WebsiteDraftVersion',
        'websiteId' => 'WebsiteId',
        'websiteStatus' => 'WebsiteStatus',
        'writingDirection' => 'WritingDirection',
    ];

    public function validate()
    {
        if (\is_array($this->diagnosisReferences)) {
            Model::validateArray($this->diagnosisReferences);
        }
        if (\is_array($this->recommendedChannels)) {
            Model::validateArray($this->recommendedChannels);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->articleConversationId) {
            $res['ArticleConversationId'] = $this->articleConversationId;
        }

        if (null !== $this->articleId) {
            $res['ArticleId'] = $this->articleId;
        }

        if (null !== $this->articleStatus) {
            $res['ArticleStatus'] = $this->articleStatus;
        }

        if (null !== $this->deliveryMode) {
            $res['DeliveryMode'] = $this->deliveryMode;
        }

        if (null !== $this->diagnosisReferences) {
            if (\is_array($this->diagnosisReferences)) {
                $res['DiagnosisReferences'] = [];
                $n1 = 0;
                foreach ($this->diagnosisReferences as $item1) {
                    $res['DiagnosisReferences'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->direction) {
            $res['Direction'] = $this->direction;
        }

        if (null !== $this->failReason) {
            $res['FailReason'] = $this->failReason;
        }

        if (null !== $this->needsAttention) {
            $res['NeedsAttention'] = $this->needsAttention;
        }

        if (null !== $this->originType) {
            $res['OriginType'] = $this->originType;
        }

        if (null !== $this->planId) {
            $res['PlanId'] = $this->planId;
        }

        if (null !== $this->plannedWebsiteId) {
            $res['PlannedWebsiteId'] = $this->plannedWebsiteId;
        }

        if (null !== $this->projectId) {
            $res['ProjectId'] = $this->projectId;
        }

        if (null !== $this->rationale) {
            $res['Rationale'] = $this->rationale;
        }

        if (null !== $this->recommendedChannels) {
            if (\is_array($this->recommendedChannels)) {
                $res['RecommendedChannels'] = [];
                $n1 = 0;
                foreach ($this->recommendedChannels as $item1) {
                    $res['RecommendedChannels'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->scheduledAt) {
            $res['ScheduledAt'] = $this->scheduledAt;
        }

        if (null !== $this->skipReason) {
            $res['SkipReason'] = $this->skipReason;
        }

        if (null !== $this->socialStatus) {
            $res['SocialStatus'] = $this->socialStatus;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->title) {
            $res['Title'] = $this->title;
        }

        if (null !== $this->topicId) {
            $res['TopicId'] = $this->topicId;
        }

        if (null !== $this->websiteDraftId) {
            $res['WebsiteDraftId'] = $this->websiteDraftId;
        }

        if (null !== $this->websiteDraftVersion) {
            $res['WebsiteDraftVersion'] = $this->websiteDraftVersion;
        }

        if (null !== $this->websiteId) {
            $res['WebsiteId'] = $this->websiteId;
        }

        if (null !== $this->websiteStatus) {
            $res['WebsiteStatus'] = $this->websiteStatus;
        }

        if (null !== $this->writingDirection) {
            $res['WritingDirection'] = $this->writingDirection;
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
        if (isset($map['ArticleConversationId'])) {
            $model->articleConversationId = $map['ArticleConversationId'];
        }

        if (isset($map['ArticleId'])) {
            $model->articleId = $map['ArticleId'];
        }

        if (isset($map['ArticleStatus'])) {
            $model->articleStatus = $map['ArticleStatus'];
        }

        if (isset($map['DeliveryMode'])) {
            $model->deliveryMode = $map['DeliveryMode'];
        }

        if (isset($map['DiagnosisReferences'])) {
            if (!empty($map['DiagnosisReferences'])) {
                $model->diagnosisReferences = [];
                $n1 = 0;
                foreach ($map['DiagnosisReferences'] as $item1) {
                    $model->diagnosisReferences[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['Direction'])) {
            $model->direction = $map['Direction'];
        }

        if (isset($map['FailReason'])) {
            $model->failReason = $map['FailReason'];
        }

        if (isset($map['NeedsAttention'])) {
            $model->needsAttention = $map['NeedsAttention'];
        }

        if (isset($map['OriginType'])) {
            $model->originType = $map['OriginType'];
        }

        if (isset($map['PlanId'])) {
            $model->planId = $map['PlanId'];
        }

        if (isset($map['PlannedWebsiteId'])) {
            $model->plannedWebsiteId = $map['PlannedWebsiteId'];
        }

        if (isset($map['ProjectId'])) {
            $model->projectId = $map['ProjectId'];
        }

        if (isset($map['Rationale'])) {
            $model->rationale = $map['Rationale'];
        }

        if (isset($map['RecommendedChannels'])) {
            if (!empty($map['RecommendedChannels'])) {
                $model->recommendedChannels = [];
                $n1 = 0;
                foreach ($map['RecommendedChannels'] as $item1) {
                    $model->recommendedChannels[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['ScheduledAt'])) {
            $model->scheduledAt = $map['ScheduledAt'];
        }

        if (isset($map['SkipReason'])) {
            $model->skipReason = $map['SkipReason'];
        }

        if (isset($map['SocialStatus'])) {
            $model->socialStatus = $map['SocialStatus'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['Title'])) {
            $model->title = $map['Title'];
        }

        if (isset($map['TopicId'])) {
            $model->topicId = $map['TopicId'];
        }

        if (isset($map['WebsiteDraftId'])) {
            $model->websiteDraftId = $map['WebsiteDraftId'];
        }

        if (isset($map['WebsiteDraftVersion'])) {
            $model->websiteDraftVersion = $map['WebsiteDraftVersion'];
        }

        if (isset($map['WebsiteId'])) {
            $model->websiteId = $map['WebsiteId'];
        }

        if (isset($map['WebsiteStatus'])) {
            $model->websiteStatus = $map['WebsiteStatus'];
        }

        if (isset($map['WritingDirection'])) {
            $model->writingDirection = $map['WritingDirection'];
        }

        return $model;
    }
}
