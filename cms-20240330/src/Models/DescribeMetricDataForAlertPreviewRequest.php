<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class DescribeMetricDataForAlertPreviewRequest extends Model
{
    /**
     * @var string
     */
    public $comparator;

    /**
     * @var string
     */
    public $conditionConfig;

    /**
     * @var string
     */
    public $datasource;

    /**
     * @var string
     */
    public $datasourceConfig;

    /**
     * @var string
     */
    public $direction;

    /**
     * @var int
     */
    public $endTime;

    /**
     * @var int
     */
    public $forecastHorizonSecs;

    /**
     * @var int
     */
    public $limit;

    /**
     * @var string
     */
    public $previewAction;

    /**
     * @var string
     */
    public $query;

    /**
     * @var string
     */
    public $queryConfig;

    /**
     * @var int
     */
    public $queryIndex;

    /**
     * @var int
     */
    public $startTime;

    /**
     * @var float
     */
    public $threshold;

    /**
     * @var string
     */
    public $workspace;
    protected $_name = [
        'comparator' => 'comparator',
        'conditionConfig' => 'conditionConfig',
        'datasource' => 'datasource',
        'datasourceConfig' => 'datasourceConfig',
        'direction' => 'direction',
        'endTime' => 'endTime',
        'forecastHorizonSecs' => 'forecastHorizonSecs',
        'limit' => 'limit',
        'previewAction' => 'previewAction',
        'query' => 'query',
        'queryConfig' => 'queryConfig',
        'queryIndex' => 'queryIndex',
        'startTime' => 'startTime',
        'threshold' => 'threshold',
        'workspace' => 'workspace',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->comparator) {
            $res['comparator'] = $this->comparator;
        }

        if (null !== $this->conditionConfig) {
            $res['conditionConfig'] = $this->conditionConfig;
        }

        if (null !== $this->datasource) {
            $res['datasource'] = $this->datasource;
        }

        if (null !== $this->datasourceConfig) {
            $res['datasourceConfig'] = $this->datasourceConfig;
        }

        if (null !== $this->direction) {
            $res['direction'] = $this->direction;
        }

        if (null !== $this->endTime) {
            $res['endTime'] = $this->endTime;
        }

        if (null !== $this->forecastHorizonSecs) {
            $res['forecastHorizonSecs'] = $this->forecastHorizonSecs;
        }

        if (null !== $this->limit) {
            $res['limit'] = $this->limit;
        }

        if (null !== $this->previewAction) {
            $res['previewAction'] = $this->previewAction;
        }

        if (null !== $this->query) {
            $res['query'] = $this->query;
        }

        if (null !== $this->queryConfig) {
            $res['queryConfig'] = $this->queryConfig;
        }

        if (null !== $this->queryIndex) {
            $res['queryIndex'] = $this->queryIndex;
        }

        if (null !== $this->startTime) {
            $res['startTime'] = $this->startTime;
        }

        if (null !== $this->threshold) {
            $res['threshold'] = $this->threshold;
        }

        if (null !== $this->workspace) {
            $res['workspace'] = $this->workspace;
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
        if (isset($map['comparator'])) {
            $model->comparator = $map['comparator'];
        }

        if (isset($map['conditionConfig'])) {
            $model->conditionConfig = $map['conditionConfig'];
        }

        if (isset($map['datasource'])) {
            $model->datasource = $map['datasource'];
        }

        if (isset($map['datasourceConfig'])) {
            $model->datasourceConfig = $map['datasourceConfig'];
        }

        if (isset($map['direction'])) {
            $model->direction = $map['direction'];
        }

        if (isset($map['endTime'])) {
            $model->endTime = $map['endTime'];
        }

        if (isset($map['forecastHorizonSecs'])) {
            $model->forecastHorizonSecs = $map['forecastHorizonSecs'];
        }

        if (isset($map['limit'])) {
            $model->limit = $map['limit'];
        }

        if (isset($map['previewAction'])) {
            $model->previewAction = $map['previewAction'];
        }

        if (isset($map['query'])) {
            $model->query = $map['query'];
        }

        if (isset($map['queryConfig'])) {
            $model->queryConfig = $map['queryConfig'];
        }

        if (isset($map['queryIndex'])) {
            $model->queryIndex = $map['queryIndex'];
        }

        if (isset($map['startTime'])) {
            $model->startTime = $map['startTime'];
        }

        if (isset($map['threshold'])) {
            $model->threshold = $map['threshold'];
        }

        if (isset($map['workspace'])) {
            $model->workspace = $map['workspace'];
        }

        return $model;
    }
}
