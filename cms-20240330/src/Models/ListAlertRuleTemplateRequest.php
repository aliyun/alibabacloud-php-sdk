<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class ListAlertRuleTemplateRequest extends Model
{
    /**
     * @var string
     */
    public $alertType;

    /**
     * @var string
     */
    public $datasource;

    /**
     * @var string
     */
    public $filterBody;

    /**
     * @var int
     */
    public $isSystem;

    /**
     * @var string
     */
    public $label;

    /**
     * @var string
     */
    public $labels;

    /**
     * @var string
     */
    public $lang;

    /**
     * @var int
     */
    public $maxResults;

    /**
     * @var string
     */
    public $namespace;

    /**
     * @var string
     */
    public $nextToken;

    /**
     * @var int
     */
    public $pageNumber;

    /**
     * @var int
     */
    public $pageSize;

    /**
     * @var string
     */
    public $productCategory;

    /**
     * @var string
     */
    public $resourceGroupId;

    /**
     * @var string
     */
    public $scenes;

    /**
     * @var string
     */
    public $schemaVersion;

    /**
     * @var string
     */
    public $subType;

    /**
     * @var Tag[]
     */
    public $tags;

    /**
     * @var string
     */
    public $templateName;

    /**
     * @var string
     */
    public $uuid;
    protected $_name = [
        'alertType' => 'alertType',
        'datasource' => 'datasource',
        'filterBody' => 'filterBody',
        'isSystem' => 'isSystem',
        'label' => 'label',
        'labels' => 'labels',
        'lang' => 'lang',
        'maxResults' => 'maxResults',
        'namespace' => 'namespace',
        'nextToken' => 'nextToken',
        'pageNumber' => 'pageNumber',
        'pageSize' => 'pageSize',
        'productCategory' => 'productCategory',
        'resourceGroupId' => 'resourceGroupId',
        'scenes' => 'scenes',
        'schemaVersion' => 'schemaVersion',
        'subType' => 'subType',
        'tags' => 'tags',
        'templateName' => 'templateName',
        'uuid' => 'uuid',
    ];

    public function validate()
    {
        if (\is_array($this->tags)) {
            Model::validateArray($this->tags);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->alertType) {
            $res['alertType'] = $this->alertType;
        }

        if (null !== $this->datasource) {
            $res['datasource'] = $this->datasource;
        }

        if (null !== $this->filterBody) {
            $res['filterBody'] = $this->filterBody;
        }

        if (null !== $this->isSystem) {
            $res['isSystem'] = $this->isSystem;
        }

        if (null !== $this->label) {
            $res['label'] = $this->label;
        }

        if (null !== $this->labels) {
            $res['labels'] = $this->labels;
        }

        if (null !== $this->lang) {
            $res['lang'] = $this->lang;
        }

        if (null !== $this->maxResults) {
            $res['maxResults'] = $this->maxResults;
        }

        if (null !== $this->namespace) {
            $res['namespace'] = $this->namespace;
        }

        if (null !== $this->nextToken) {
            $res['nextToken'] = $this->nextToken;
        }

        if (null !== $this->pageNumber) {
            $res['pageNumber'] = $this->pageNumber;
        }

        if (null !== $this->pageSize) {
            $res['pageSize'] = $this->pageSize;
        }

        if (null !== $this->productCategory) {
            $res['productCategory'] = $this->productCategory;
        }

        if (null !== $this->resourceGroupId) {
            $res['resourceGroupId'] = $this->resourceGroupId;
        }

        if (null !== $this->scenes) {
            $res['scenes'] = $this->scenes;
        }

        if (null !== $this->schemaVersion) {
            $res['schemaVersion'] = $this->schemaVersion;
        }

        if (null !== $this->subType) {
            $res['subType'] = $this->subType;
        }

        if (null !== $this->tags) {
            if (\is_array($this->tags)) {
                $res['tags'] = [];
                $n1 = 0;
                foreach ($this->tags as $item1) {
                    $res['tags'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->templateName) {
            $res['templateName'] = $this->templateName;
        }

        if (null !== $this->uuid) {
            $res['uuid'] = $this->uuid;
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
        if (isset($map['alertType'])) {
            $model->alertType = $map['alertType'];
        }

        if (isset($map['datasource'])) {
            $model->datasource = $map['datasource'];
        }

        if (isset($map['filterBody'])) {
            $model->filterBody = $map['filterBody'];
        }

        if (isset($map['isSystem'])) {
            $model->isSystem = $map['isSystem'];
        }

        if (isset($map['label'])) {
            $model->label = $map['label'];
        }

        if (isset($map['labels'])) {
            $model->labels = $map['labels'];
        }

        if (isset($map['lang'])) {
            $model->lang = $map['lang'];
        }

        if (isset($map['maxResults'])) {
            $model->maxResults = $map['maxResults'];
        }

        if (isset($map['namespace'])) {
            $model->namespace = $map['namespace'];
        }

        if (isset($map['nextToken'])) {
            $model->nextToken = $map['nextToken'];
        }

        if (isset($map['pageNumber'])) {
            $model->pageNumber = $map['pageNumber'];
        }

        if (isset($map['pageSize'])) {
            $model->pageSize = $map['pageSize'];
        }

        if (isset($map['productCategory'])) {
            $model->productCategory = $map['productCategory'];
        }

        if (isset($map['resourceGroupId'])) {
            $model->resourceGroupId = $map['resourceGroupId'];
        }

        if (isset($map['scenes'])) {
            $model->scenes = $map['scenes'];
        }

        if (isset($map['schemaVersion'])) {
            $model->schemaVersion = $map['schemaVersion'];
        }

        if (isset($map['subType'])) {
            $model->subType = $map['subType'];
        }

        if (isset($map['tags'])) {
            if (!empty($map['tags'])) {
                $model->tags = [];
                $n1 = 0;
                foreach ($map['tags'] as $item1) {
                    $model->tags[$n1] = Tag::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['templateName'])) {
            $model->templateName = $map['templateName'];
        }

        if (isset($map['uuid'])) {
            $model->uuid = $map['uuid'];
        }

        return $model;
    }
}
