<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models;

use AlibabaCloud\Dara\Model;

class QueryDataAnalysisGraphRequest extends Model
{
    /**
     * @var string
     */
    public $datasourceId;

    /**
     * @var string
     */
    public $datasourceName;

    /**
     * @var string
     */
    public $datasourceType;

    /**
     * @var string
     */
    public $direction;

    /**
     * @var string
     */
    public $domain;

    /**
     * @var bool
     */
    public $domainRootsOnly;

    /**
     * @var int
     */
    public $hops;

    /**
     * @var string
     */
    public $key;

    /**
     * @var string
     */
    public $label;

    /**
     * @var int
     */
    public $limit;

    /**
     * @var string
     */
    public $matchMode;

    /**
     * @var int
     */
    public $maxEdges;

    /**
     * @var int
     */
    public $maxNodes;

    /**
     * @var int
     */
    public $maxTaskRoots;

    /**
     * @var string
     */
    public $operation;

    /**
     * @var int
     */
    public $page;

    /**
     * @var string
     */
    public $query;

    /**
     * @var string
     */
    public $relationType;

    /**
     * @var string[]
     */
    public $scope;

    /**
     * @var int
     */
    public $size;

    /**
     * @var bool
     */
    public $skeleton;

    /**
     * @var string
     */
    public $sourceKey;

    /**
     * @var string
     */
    public $targetKey;

    /**
     * @var bool
     */
    public $taskRoots;

    /**
     * @var bool
     */
    public $usageFilter;

    /**
     * @var string
     */
    public $view;

    /**
     * @var string
     */
    public $zone;

    /**
     * @var string
     */
    public $zoneMode;
    protected $_name = [
        'datasourceId' => 'datasourceId',
        'datasourceName' => 'datasourceName',
        'datasourceType' => 'datasourceType',
        'direction' => 'direction',
        'domain' => 'domain',
        'domainRootsOnly' => 'domainRootsOnly',
        'hops' => 'hops',
        'key' => 'key',
        'label' => 'label',
        'limit' => 'limit',
        'matchMode' => 'matchMode',
        'maxEdges' => 'maxEdges',
        'maxNodes' => 'maxNodes',
        'maxTaskRoots' => 'maxTaskRoots',
        'operation' => 'operation',
        'page' => 'page',
        'query' => 'query',
        'relationType' => 'relationType',
        'scope' => 'scope',
        'size' => 'size',
        'skeleton' => 'skeleton',
        'sourceKey' => 'sourceKey',
        'targetKey' => 'targetKey',
        'taskRoots' => 'taskRoots',
        'usageFilter' => 'usageFilter',
        'view' => 'view',
        'zone' => 'zone',
        'zoneMode' => 'zoneMode',
    ];

    public function validate()
    {
        if (\is_array($this->scope)) {
            Model::validateArray($this->scope);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->datasourceId) {
            $res['datasourceId'] = $this->datasourceId;
        }

        if (null !== $this->datasourceName) {
            $res['datasourceName'] = $this->datasourceName;
        }

        if (null !== $this->datasourceType) {
            $res['datasourceType'] = $this->datasourceType;
        }

        if (null !== $this->direction) {
            $res['direction'] = $this->direction;
        }

        if (null !== $this->domain) {
            $res['domain'] = $this->domain;
        }

        if (null !== $this->domainRootsOnly) {
            $res['domainRootsOnly'] = $this->domainRootsOnly;
        }

        if (null !== $this->hops) {
            $res['hops'] = $this->hops;
        }

        if (null !== $this->key) {
            $res['key'] = $this->key;
        }

        if (null !== $this->label) {
            $res['label'] = $this->label;
        }

        if (null !== $this->limit) {
            $res['limit'] = $this->limit;
        }

        if (null !== $this->matchMode) {
            $res['matchMode'] = $this->matchMode;
        }

        if (null !== $this->maxEdges) {
            $res['maxEdges'] = $this->maxEdges;
        }

        if (null !== $this->maxNodes) {
            $res['maxNodes'] = $this->maxNodes;
        }

        if (null !== $this->maxTaskRoots) {
            $res['maxTaskRoots'] = $this->maxTaskRoots;
        }

        if (null !== $this->operation) {
            $res['operation'] = $this->operation;
        }

        if (null !== $this->page) {
            $res['page'] = $this->page;
        }

        if (null !== $this->query) {
            $res['query'] = $this->query;
        }

        if (null !== $this->relationType) {
            $res['relationType'] = $this->relationType;
        }

        if (null !== $this->scope) {
            if (\is_array($this->scope)) {
                $res['scope'] = [];
                $n1 = 0;
                foreach ($this->scope as $item1) {
                    $res['scope'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->size) {
            $res['size'] = $this->size;
        }

        if (null !== $this->skeleton) {
            $res['skeleton'] = $this->skeleton;
        }

        if (null !== $this->sourceKey) {
            $res['sourceKey'] = $this->sourceKey;
        }

        if (null !== $this->targetKey) {
            $res['targetKey'] = $this->targetKey;
        }

        if (null !== $this->taskRoots) {
            $res['taskRoots'] = $this->taskRoots;
        }

        if (null !== $this->usageFilter) {
            $res['usageFilter'] = $this->usageFilter;
        }

        if (null !== $this->view) {
            $res['view'] = $this->view;
        }

        if (null !== $this->zone) {
            $res['zone'] = $this->zone;
        }

        if (null !== $this->zoneMode) {
            $res['zoneMode'] = $this->zoneMode;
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
        if (isset($map['datasourceId'])) {
            $model->datasourceId = $map['datasourceId'];
        }

        if (isset($map['datasourceName'])) {
            $model->datasourceName = $map['datasourceName'];
        }

        if (isset($map['datasourceType'])) {
            $model->datasourceType = $map['datasourceType'];
        }

        if (isset($map['direction'])) {
            $model->direction = $map['direction'];
        }

        if (isset($map['domain'])) {
            $model->domain = $map['domain'];
        }

        if (isset($map['domainRootsOnly'])) {
            $model->domainRootsOnly = $map['domainRootsOnly'];
        }

        if (isset($map['hops'])) {
            $model->hops = $map['hops'];
        }

        if (isset($map['key'])) {
            $model->key = $map['key'];
        }

        if (isset($map['label'])) {
            $model->label = $map['label'];
        }

        if (isset($map['limit'])) {
            $model->limit = $map['limit'];
        }

        if (isset($map['matchMode'])) {
            $model->matchMode = $map['matchMode'];
        }

        if (isset($map['maxEdges'])) {
            $model->maxEdges = $map['maxEdges'];
        }

        if (isset($map['maxNodes'])) {
            $model->maxNodes = $map['maxNodes'];
        }

        if (isset($map['maxTaskRoots'])) {
            $model->maxTaskRoots = $map['maxTaskRoots'];
        }

        if (isset($map['operation'])) {
            $model->operation = $map['operation'];
        }

        if (isset($map['page'])) {
            $model->page = $map['page'];
        }

        if (isset($map['query'])) {
            $model->query = $map['query'];
        }

        if (isset($map['relationType'])) {
            $model->relationType = $map['relationType'];
        }

        if (isset($map['scope'])) {
            if (!empty($map['scope'])) {
                $model->scope = [];
                $n1 = 0;
                foreach ($map['scope'] as $item1) {
                    $model->scope[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['size'])) {
            $model->size = $map['size'];
        }

        if (isset($map['skeleton'])) {
            $model->skeleton = $map['skeleton'];
        }

        if (isset($map['sourceKey'])) {
            $model->sourceKey = $map['sourceKey'];
        }

        if (isset($map['targetKey'])) {
            $model->targetKey = $map['targetKey'];
        }

        if (isset($map['taskRoots'])) {
            $model->taskRoots = $map['taskRoots'];
        }

        if (isset($map['usageFilter'])) {
            $model->usageFilter = $map['usageFilter'];
        }

        if (isset($map['view'])) {
            $model->view = $map['view'];
        }

        if (isset($map['zone'])) {
            $model->zone = $map['zone'];
        }

        if (isset($map['zoneMode'])) {
            $model->zoneMode = $map['zoneMode'];
        }

        return $model;
    }
}
