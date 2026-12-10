<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\ListTestObjectFeaturesResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\ATS\V20261111\Models\ListTestObjectFeaturesResponseBody\data\items;
use AlibabaCloud\SDK\ATS\V20261111\Models\ListTestObjectFeaturesResponseBody\data\modules;

class data extends Model
{
    /**
     * @var int
     */
    public $catalogRevision;

    /**
     * @var string
     */
    public $featureMapStatus;

    /**
     * @var bool
     */
    public $hasMore;

    /**
     * @var items[]
     */
    public $items;

    /**
     * @var int
     */
    public $maxResults;

    /**
     * @var modules[]
     */
    public $modules;

    /**
     * @var string
     */
    public $nextToken;
    protected $_name = [
        'catalogRevision' => 'CatalogRevision',
        'featureMapStatus' => 'FeatureMapStatus',
        'hasMore' => 'HasMore',
        'items' => 'Items',
        'maxResults' => 'MaxResults',
        'modules' => 'Modules',
        'nextToken' => 'NextToken',
    ];

    public function validate()
    {
        if (\is_array($this->items)) {
            Model::validateArray($this->items);
        }
        if (\is_array($this->modules)) {
            Model::validateArray($this->modules);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->catalogRevision) {
            $res['CatalogRevision'] = $this->catalogRevision;
        }

        if (null !== $this->featureMapStatus) {
            $res['FeatureMapStatus'] = $this->featureMapStatus;
        }

        if (null !== $this->hasMore) {
            $res['HasMore'] = $this->hasMore;
        }

        if (null !== $this->items) {
            if (\is_array($this->items)) {
                $res['Items'] = [];
                $n1 = 0;
                foreach ($this->items as $item1) {
                    $res['Items'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->maxResults) {
            $res['MaxResults'] = $this->maxResults;
        }

        if (null !== $this->modules) {
            if (\is_array($this->modules)) {
                $res['Modules'] = [];
                $n1 = 0;
                foreach ($this->modules as $item1) {
                    $res['Modules'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->nextToken) {
            $res['NextToken'] = $this->nextToken;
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
        if (isset($map['CatalogRevision'])) {
            $model->catalogRevision = $map['CatalogRevision'];
        }

        if (isset($map['FeatureMapStatus'])) {
            $model->featureMapStatus = $map['FeatureMapStatus'];
        }

        if (isset($map['HasMore'])) {
            $model->hasMore = $map['HasMore'];
        }

        if (isset($map['Items'])) {
            if (!empty($map['Items'])) {
                $model->items = [];
                $n1 = 0;
                foreach ($map['Items'] as $item1) {
                    $model->items[$n1] = items::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['MaxResults'])) {
            $model->maxResults = $map['MaxResults'];
        }

        if (isset($map['Modules'])) {
            if (!empty($map['Modules'])) {
                $model->modules = [];
                $n1 = 0;
                foreach ($map['Modules'] as $item1) {
                    $model->modules[$n1] = modules::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['NextToken'])) {
            $model->nextToken = $map['NextToken'];
        }

        return $model;
    }
}
