<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models;

use AlibabaCloud\Dara\Model;

class MarketingContentTodo extends Model
{
    /**
     * @var string
     */
    public $articleId;

    /**
     * @var string
     */
    public $conversationId;

    /**
     * @var string
     */
    public $planId;

    /**
     * @var string
     */
    public $projectId;

    /**
     * @var string
     */
    public $reason;

    /**
     * @var string
     */
    public $scheduledAt;

    /**
     * @var string
     */
    public $socialStatus;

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
    public $websiteStatus;
    protected $_name = [
        'articleId' => 'ArticleId',
        'conversationId' => 'ConversationId',
        'planId' => 'PlanId',
        'projectId' => 'ProjectId',
        'reason' => 'Reason',
        'scheduledAt' => 'ScheduledAt',
        'socialStatus' => 'SocialStatus',
        'title' => 'Title',
        'topicId' => 'TopicId',
        'websiteStatus' => 'WebsiteStatus',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->articleId) {
            $res['ArticleId'] = $this->articleId;
        }

        if (null !== $this->conversationId) {
            $res['ConversationId'] = $this->conversationId;
        }

        if (null !== $this->planId) {
            $res['PlanId'] = $this->planId;
        }

        if (null !== $this->projectId) {
            $res['ProjectId'] = $this->projectId;
        }

        if (null !== $this->reason) {
            $res['Reason'] = $this->reason;
        }

        if (null !== $this->scheduledAt) {
            $res['ScheduledAt'] = $this->scheduledAt;
        }

        if (null !== $this->socialStatus) {
            $res['SocialStatus'] = $this->socialStatus;
        }

        if (null !== $this->title) {
            $res['Title'] = $this->title;
        }

        if (null !== $this->topicId) {
            $res['TopicId'] = $this->topicId;
        }

        if (null !== $this->websiteStatus) {
            $res['WebsiteStatus'] = $this->websiteStatus;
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
        if (isset($map['ArticleId'])) {
            $model->articleId = $map['ArticleId'];
        }

        if (isset($map['ConversationId'])) {
            $model->conversationId = $map['ConversationId'];
        }

        if (isset($map['PlanId'])) {
            $model->planId = $map['PlanId'];
        }

        if (isset($map['ProjectId'])) {
            $model->projectId = $map['ProjectId'];
        }

        if (isset($map['Reason'])) {
            $model->reason = $map['Reason'];
        }

        if (isset($map['ScheduledAt'])) {
            $model->scheduledAt = $map['ScheduledAt'];
        }

        if (isset($map['SocialStatus'])) {
            $model->socialStatus = $map['SocialStatus'];
        }

        if (isset($map['Title'])) {
            $model->title = $map['Title'];
        }

        if (isset($map['TopicId'])) {
            $model->topicId = $map['TopicId'];
        }

        if (isset($map['WebsiteStatus'])) {
            $model->websiteStatus = $map['WebsiteStatus'];
        }

        return $model;
    }
}
