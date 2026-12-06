<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models;

use AlibabaCloud\Dara\Model;

class MarketingOverview extends Model
{
    /**
     * @var MarketingChannelDistribution[]
     */
    public $channelDistribution;

    /**
     * @var int
     */
    public $contentGenerationFailedCount;

    /**
     * @var int
     */
    public $contentTodoCount;

    /**
     * @var int
     */
    public $distributedArticles;

    /**
     * @var int
     */
    public $endedPlanCount;

    /**
     * @var MarketingEndedPlan[]
     */
    public $endedPlans;

    /**
     * @var int
     */
    public $generatedArticleTasks;

    /**
     * @var int
     */
    public $generatedImageTasks;

    /**
     * @var int
     */
    public $generatedVideoTasks;

    /**
     * @var MarketingGenerationDay[]
     */
    public $generationTrend;

    /**
     * @var MarketingDiagnosisSummary[]
     */
    public $latestSingleDiagnoses;

    /**
     * @var int
     */
    public $pendingDistributionCount;

    /**
     * @var int
     */
    public $pendingPlanDrafts;

    /**
     * @var int
     */
    public $singleDiagnosisCount;

    /**
     * @var string
     */
    public $timezone;

    /**
     * @var int
     */
    public $unknownGeneratedTimeCount;

    /**
     * @var int
     */
    public $unknownPublishedTimeCount;

    /**
     * @var MarketingDiagnosisSummary[]
     */
    public $unreadDiagnoses;

    /**
     * @var int
     */
    public $unreadDiagnosisCount;

    /**
     * @var int
     */
    public $websitePublishFailedCount;

    /**
     * @var int
     */
    public $windowEnd;

    /**
     * @var int
     */
    public $windowStart;
    protected $_name = [
        'channelDistribution' => 'ChannelDistribution',
        'contentGenerationFailedCount' => 'ContentGenerationFailedCount',
        'contentTodoCount' => 'ContentTodoCount',
        'distributedArticles' => 'DistributedArticles',
        'endedPlanCount' => 'EndedPlanCount',
        'endedPlans' => 'EndedPlans',
        'generatedArticleTasks' => 'GeneratedArticleTasks',
        'generatedImageTasks' => 'GeneratedImageTasks',
        'generatedVideoTasks' => 'GeneratedVideoTasks',
        'generationTrend' => 'GenerationTrend',
        'latestSingleDiagnoses' => 'LatestSingleDiagnoses',
        'pendingDistributionCount' => 'PendingDistributionCount',
        'pendingPlanDrafts' => 'PendingPlanDrafts',
        'singleDiagnosisCount' => 'SingleDiagnosisCount',
        'timezone' => 'Timezone',
        'unknownGeneratedTimeCount' => 'UnknownGeneratedTimeCount',
        'unknownPublishedTimeCount' => 'UnknownPublishedTimeCount',
        'unreadDiagnoses' => 'UnreadDiagnoses',
        'unreadDiagnosisCount' => 'UnreadDiagnosisCount',
        'websitePublishFailedCount' => 'WebsitePublishFailedCount',
        'windowEnd' => 'WindowEnd',
        'windowStart' => 'WindowStart',
    ];

    public function validate()
    {
        if (\is_array($this->channelDistribution)) {
            Model::validateArray($this->channelDistribution);
        }
        if (\is_array($this->endedPlans)) {
            Model::validateArray($this->endedPlans);
        }
        if (\is_array($this->generationTrend)) {
            Model::validateArray($this->generationTrend);
        }
        if (\is_array($this->latestSingleDiagnoses)) {
            Model::validateArray($this->latestSingleDiagnoses);
        }
        if (\is_array($this->unreadDiagnoses)) {
            Model::validateArray($this->unreadDiagnoses);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->channelDistribution) {
            if (\is_array($this->channelDistribution)) {
                $res['ChannelDistribution'] = [];
                $n1 = 0;
                foreach ($this->channelDistribution as $item1) {
                    $res['ChannelDistribution'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->contentGenerationFailedCount) {
            $res['ContentGenerationFailedCount'] = $this->contentGenerationFailedCount;
        }

        if (null !== $this->contentTodoCount) {
            $res['ContentTodoCount'] = $this->contentTodoCount;
        }

        if (null !== $this->distributedArticles) {
            $res['DistributedArticles'] = $this->distributedArticles;
        }

        if (null !== $this->endedPlanCount) {
            $res['EndedPlanCount'] = $this->endedPlanCount;
        }

        if (null !== $this->endedPlans) {
            if (\is_array($this->endedPlans)) {
                $res['EndedPlans'] = [];
                $n1 = 0;
                foreach ($this->endedPlans as $item1) {
                    $res['EndedPlans'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->generatedArticleTasks) {
            $res['GeneratedArticleTasks'] = $this->generatedArticleTasks;
        }

        if (null !== $this->generatedImageTasks) {
            $res['GeneratedImageTasks'] = $this->generatedImageTasks;
        }

        if (null !== $this->generatedVideoTasks) {
            $res['GeneratedVideoTasks'] = $this->generatedVideoTasks;
        }

        if (null !== $this->generationTrend) {
            if (\is_array($this->generationTrend)) {
                $res['GenerationTrend'] = [];
                $n1 = 0;
                foreach ($this->generationTrend as $item1) {
                    $res['GenerationTrend'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->latestSingleDiagnoses) {
            if (\is_array($this->latestSingleDiagnoses)) {
                $res['LatestSingleDiagnoses'] = [];
                $n1 = 0;
                foreach ($this->latestSingleDiagnoses as $item1) {
                    $res['LatestSingleDiagnoses'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->pendingDistributionCount) {
            $res['PendingDistributionCount'] = $this->pendingDistributionCount;
        }

        if (null !== $this->pendingPlanDrafts) {
            $res['PendingPlanDrafts'] = $this->pendingPlanDrafts;
        }

        if (null !== $this->singleDiagnosisCount) {
            $res['SingleDiagnosisCount'] = $this->singleDiagnosisCount;
        }

        if (null !== $this->timezone) {
            $res['Timezone'] = $this->timezone;
        }

        if (null !== $this->unknownGeneratedTimeCount) {
            $res['UnknownGeneratedTimeCount'] = $this->unknownGeneratedTimeCount;
        }

        if (null !== $this->unknownPublishedTimeCount) {
            $res['UnknownPublishedTimeCount'] = $this->unknownPublishedTimeCount;
        }

        if (null !== $this->unreadDiagnoses) {
            if (\is_array($this->unreadDiagnoses)) {
                $res['UnreadDiagnoses'] = [];
                $n1 = 0;
                foreach ($this->unreadDiagnoses as $item1) {
                    $res['UnreadDiagnoses'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->unreadDiagnosisCount) {
            $res['UnreadDiagnosisCount'] = $this->unreadDiagnosisCount;
        }

        if (null !== $this->websitePublishFailedCount) {
            $res['WebsitePublishFailedCount'] = $this->websitePublishFailedCount;
        }

        if (null !== $this->windowEnd) {
            $res['WindowEnd'] = $this->windowEnd;
        }

        if (null !== $this->windowStart) {
            $res['WindowStart'] = $this->windowStart;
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
        if (isset($map['ChannelDistribution'])) {
            if (!empty($map['ChannelDistribution'])) {
                $model->channelDistribution = [];
                $n1 = 0;
                foreach ($map['ChannelDistribution'] as $item1) {
                    $model->channelDistribution[$n1] = MarketingChannelDistribution::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['ContentGenerationFailedCount'])) {
            $model->contentGenerationFailedCount = $map['ContentGenerationFailedCount'];
        }

        if (isset($map['ContentTodoCount'])) {
            $model->contentTodoCount = $map['ContentTodoCount'];
        }

        if (isset($map['DistributedArticles'])) {
            $model->distributedArticles = $map['DistributedArticles'];
        }

        if (isset($map['EndedPlanCount'])) {
            $model->endedPlanCount = $map['EndedPlanCount'];
        }

        if (isset($map['EndedPlans'])) {
            if (!empty($map['EndedPlans'])) {
                $model->endedPlans = [];
                $n1 = 0;
                foreach ($map['EndedPlans'] as $item1) {
                    $model->endedPlans[$n1] = MarketingEndedPlan::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['GeneratedArticleTasks'])) {
            $model->generatedArticleTasks = $map['GeneratedArticleTasks'];
        }

        if (isset($map['GeneratedImageTasks'])) {
            $model->generatedImageTasks = $map['GeneratedImageTasks'];
        }

        if (isset($map['GeneratedVideoTasks'])) {
            $model->generatedVideoTasks = $map['GeneratedVideoTasks'];
        }

        if (isset($map['GenerationTrend'])) {
            if (!empty($map['GenerationTrend'])) {
                $model->generationTrend = [];
                $n1 = 0;
                foreach ($map['GenerationTrend'] as $item1) {
                    $model->generationTrend[$n1] = MarketingGenerationDay::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['LatestSingleDiagnoses'])) {
            if (!empty($map['LatestSingleDiagnoses'])) {
                $model->latestSingleDiagnoses = [];
                $n1 = 0;
                foreach ($map['LatestSingleDiagnoses'] as $item1) {
                    $model->latestSingleDiagnoses[$n1] = MarketingDiagnosisSummary::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['PendingDistributionCount'])) {
            $model->pendingDistributionCount = $map['PendingDistributionCount'];
        }

        if (isset($map['PendingPlanDrafts'])) {
            $model->pendingPlanDrafts = $map['PendingPlanDrafts'];
        }

        if (isset($map['SingleDiagnosisCount'])) {
            $model->singleDiagnosisCount = $map['SingleDiagnosisCount'];
        }

        if (isset($map['Timezone'])) {
            $model->timezone = $map['Timezone'];
        }

        if (isset($map['UnknownGeneratedTimeCount'])) {
            $model->unknownGeneratedTimeCount = $map['UnknownGeneratedTimeCount'];
        }

        if (isset($map['UnknownPublishedTimeCount'])) {
            $model->unknownPublishedTimeCount = $map['UnknownPublishedTimeCount'];
        }

        if (isset($map['UnreadDiagnoses'])) {
            if (!empty($map['UnreadDiagnoses'])) {
                $model->unreadDiagnoses = [];
                $n1 = 0;
                foreach ($map['UnreadDiagnoses'] as $item1) {
                    $model->unreadDiagnoses[$n1] = MarketingDiagnosisSummary::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['UnreadDiagnosisCount'])) {
            $model->unreadDiagnosisCount = $map['UnreadDiagnosisCount'];
        }

        if (isset($map['WebsitePublishFailedCount'])) {
            $model->websitePublishFailedCount = $map['WebsitePublishFailedCount'];
        }

        if (isset($map['WindowEnd'])) {
            $model->windowEnd = $map['WindowEnd'];
        }

        if (isset($map['WindowStart'])) {
            $model->windowStart = $map['WindowStart'];
        }

        return $model;
    }
}
