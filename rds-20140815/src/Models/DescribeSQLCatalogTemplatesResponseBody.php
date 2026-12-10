<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Rds\V20140815\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Rds\V20140815\Models\DescribeSQLCatalogTemplatesResponseBody\dataCompleteness;
use AlibabaCloud\SDK\Rds\V20140815\Models\DescribeSQLCatalogTemplatesResponseBody\templates;
use AlibabaCloud\SDK\Rds\V20140815\Models\DescribeSQLCatalogTemplatesResponseBody\trendPoints;
use AlibabaCloud\SDK\Rds\V20140815\Models\DescribeSQLCatalogTemplatesResponseBody\trendTemplates;

class DescribeSQLCatalogTemplatesResponseBody extends Model
{
    /**
     * @var dataCompleteness
     */
    public $dataCompleteness;

    /**
     * @var int
     */
    public $generation;

    /**
     * @var string
     */
    public $latestSourceCompleteThrough;

    /**
     * @var string
     */
    public $latestSourceSnapshotId;

    /**
     * @var string
     */
    public $nextToken;

    /**
     * @var string
     */
    public $normalizerVersion;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var string
     */
    public $statisticsWindow;

    /**
     * @var templates[]
     */
    public $templates;

    /**
     * @var string
     */
    public $timeBucketInterval;

    /**
     * @var trendPoints[]
     */
    public $trendPoints;

    /**
     * @var trendTemplates[]
     */
    public $trendTemplates;

    /**
     * @var string
     */
    public $windowEndTime;

    /**
     * @var string
     */
    public $windowStartTime;
    protected $_name = [
        'dataCompleteness' => 'DataCompleteness',
        'generation' => 'Generation',
        'latestSourceCompleteThrough' => 'LatestSourceCompleteThrough',
        'latestSourceSnapshotId' => 'LatestSourceSnapshotId',
        'nextToken' => 'NextToken',
        'normalizerVersion' => 'NormalizerVersion',
        'requestId' => 'RequestId',
        'statisticsWindow' => 'StatisticsWindow',
        'templates' => 'Templates',
        'timeBucketInterval' => 'TimeBucketInterval',
        'trendPoints' => 'TrendPoints',
        'trendTemplates' => 'TrendTemplates',
        'windowEndTime' => 'WindowEndTime',
        'windowStartTime' => 'WindowStartTime',
    ];

    public function validate()
    {
        if (null !== $this->dataCompleteness) {
            $this->dataCompleteness->validate();
        }
        if (\is_array($this->templates)) {
            Model::validateArray($this->templates);
        }
        if (\is_array($this->trendPoints)) {
            Model::validateArray($this->trendPoints);
        }
        if (\is_array($this->trendTemplates)) {
            Model::validateArray($this->trendTemplates);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->dataCompleteness) {
            $res['DataCompleteness'] = null !== $this->dataCompleteness ? $this->dataCompleteness->toArray($noStream) : $this->dataCompleteness;
        }

        if (null !== $this->generation) {
            $res['Generation'] = $this->generation;
        }

        if (null !== $this->latestSourceCompleteThrough) {
            $res['LatestSourceCompleteThrough'] = $this->latestSourceCompleteThrough;
        }

        if (null !== $this->latestSourceSnapshotId) {
            $res['LatestSourceSnapshotId'] = $this->latestSourceSnapshotId;
        }

        if (null !== $this->nextToken) {
            $res['NextToken'] = $this->nextToken;
        }

        if (null !== $this->normalizerVersion) {
            $res['NormalizerVersion'] = $this->normalizerVersion;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->statisticsWindow) {
            $res['StatisticsWindow'] = $this->statisticsWindow;
        }

        if (null !== $this->templates) {
            if (\is_array($this->templates)) {
                $res['Templates'] = [];
                $n1 = 0;
                foreach ($this->templates as $item1) {
                    $res['Templates'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->timeBucketInterval) {
            $res['TimeBucketInterval'] = $this->timeBucketInterval;
        }

        if (null !== $this->trendPoints) {
            if (\is_array($this->trendPoints)) {
                $res['TrendPoints'] = [];
                $n1 = 0;
                foreach ($this->trendPoints as $item1) {
                    $res['TrendPoints'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->trendTemplates) {
            if (\is_array($this->trendTemplates)) {
                $res['TrendTemplates'] = [];
                $n1 = 0;
                foreach ($this->trendTemplates as $item1) {
                    $res['TrendTemplates'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->windowEndTime) {
            $res['WindowEndTime'] = $this->windowEndTime;
        }

        if (null !== $this->windowStartTime) {
            $res['WindowStartTime'] = $this->windowStartTime;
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
        if (isset($map['DataCompleteness'])) {
            $model->dataCompleteness = dataCompleteness::fromMap($map['DataCompleteness']);
        }

        if (isset($map['Generation'])) {
            $model->generation = $map['Generation'];
        }

        if (isset($map['LatestSourceCompleteThrough'])) {
            $model->latestSourceCompleteThrough = $map['LatestSourceCompleteThrough'];
        }

        if (isset($map['LatestSourceSnapshotId'])) {
            $model->latestSourceSnapshotId = $map['LatestSourceSnapshotId'];
        }

        if (isset($map['NextToken'])) {
            $model->nextToken = $map['NextToken'];
        }

        if (isset($map['NormalizerVersion'])) {
            $model->normalizerVersion = $map['NormalizerVersion'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['StatisticsWindow'])) {
            $model->statisticsWindow = $map['StatisticsWindow'];
        }

        if (isset($map['Templates'])) {
            if (!empty($map['Templates'])) {
                $model->templates = [];
                $n1 = 0;
                foreach ($map['Templates'] as $item1) {
                    $model->templates[$n1] = templates::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['TimeBucketInterval'])) {
            $model->timeBucketInterval = $map['TimeBucketInterval'];
        }

        if (isset($map['TrendPoints'])) {
            if (!empty($map['TrendPoints'])) {
                $model->trendPoints = [];
                $n1 = 0;
                foreach ($map['TrendPoints'] as $item1) {
                    $model->trendPoints[$n1] = trendPoints::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['TrendTemplates'])) {
            if (!empty($map['TrendTemplates'])) {
                $model->trendTemplates = [];
                $n1 = 0;
                foreach ($map['TrendTemplates'] as $item1) {
                    $model->trendTemplates[$n1] = trendTemplates::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['WindowEndTime'])) {
            $model->windowEndTime = $map['WindowEndTime'];
        }

        if (isset($map['WindowStartTime'])) {
            $model->windowStartTime = $map['WindowStartTime'];
        }

        return $model;
    }
}
