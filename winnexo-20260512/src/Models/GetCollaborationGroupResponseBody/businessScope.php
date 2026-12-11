<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WinNexo\V20260512\Models\GetCollaborationGroupResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\WinNexo\V20260512\Models\GetCollaborationGroupResponseBody\businessScope\directAnalysisViews;
use AlibabaCloud\SDK\WinNexo\V20260512\Models\GetCollaborationGroupResponseBody\businessScope\directRelations;
use AlibabaCloud\SDK\WinNexo\V20260512\Models\GetCollaborationGroupResponseBody\businessScope\indirectRelations;

class businessScope extends Model
{
    /**
     * @var string[]
     */
    public $coreAttributeNames;

    /**
     * @var string[]
     */
    public $coreObjectIds;

    /**
     * @var string
     */
    public $coreObjectType;

    /**
     * @var directAnalysisViews[]
     */
    public $directAnalysisViews;

    /**
     * @var directRelations[]
     */
    public $directRelations;

    /**
     * @var string
     */
    public $graphName;

    /**
     * @var indirectRelations[]
     */
    public $indirectRelations;

    /**
     * @var bool
     */
    public $isComplete;

    /**
     * @var string
     */
    public $mappingStatus;

    /**
     * @var string
     */
    public $scopeMode;
    protected $_name = [
        'coreAttributeNames' => 'coreAttributeNames',
        'coreObjectIds' => 'coreObjectIds',
        'coreObjectType' => 'coreObjectType',
        'directAnalysisViews' => 'directAnalysisViews',
        'directRelations' => 'directRelations',
        'graphName' => 'graphName',
        'indirectRelations' => 'indirectRelations',
        'isComplete' => 'isComplete',
        'mappingStatus' => 'mappingStatus',
        'scopeMode' => 'scopeMode',
    ];

    public function validate()
    {
        if (\is_array($this->coreAttributeNames)) {
            Model::validateArray($this->coreAttributeNames);
        }
        if (\is_array($this->coreObjectIds)) {
            Model::validateArray($this->coreObjectIds);
        }
        if (\is_array($this->directAnalysisViews)) {
            Model::validateArray($this->directAnalysisViews);
        }
        if (\is_array($this->directRelations)) {
            Model::validateArray($this->directRelations);
        }
        if (\is_array($this->indirectRelations)) {
            Model::validateArray($this->indirectRelations);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->coreAttributeNames) {
            if (\is_array($this->coreAttributeNames)) {
                $res['coreAttributeNames'] = [];
                $n1 = 0;
                foreach ($this->coreAttributeNames as $item1) {
                    $res['coreAttributeNames'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->coreObjectIds) {
            if (\is_array($this->coreObjectIds)) {
                $res['coreObjectIds'] = [];
                $n1 = 0;
                foreach ($this->coreObjectIds as $item1) {
                    $res['coreObjectIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->coreObjectType) {
            $res['coreObjectType'] = $this->coreObjectType;
        }

        if (null !== $this->directAnalysisViews) {
            if (\is_array($this->directAnalysisViews)) {
                $res['directAnalysisViews'] = [];
                $n1 = 0;
                foreach ($this->directAnalysisViews as $item1) {
                    $res['directAnalysisViews'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->directRelations) {
            if (\is_array($this->directRelations)) {
                $res['directRelations'] = [];
                $n1 = 0;
                foreach ($this->directRelations as $item1) {
                    $res['directRelations'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->graphName) {
            $res['graphName'] = $this->graphName;
        }

        if (null !== $this->indirectRelations) {
            if (\is_array($this->indirectRelations)) {
                $res['indirectRelations'] = [];
                $n1 = 0;
                foreach ($this->indirectRelations as $item1) {
                    $res['indirectRelations'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->isComplete) {
            $res['isComplete'] = $this->isComplete;
        }

        if (null !== $this->mappingStatus) {
            $res['mappingStatus'] = $this->mappingStatus;
        }

        if (null !== $this->scopeMode) {
            $res['scopeMode'] = $this->scopeMode;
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
        if (isset($map['coreAttributeNames'])) {
            if (!empty($map['coreAttributeNames'])) {
                $model->coreAttributeNames = [];
                $n1 = 0;
                foreach ($map['coreAttributeNames'] as $item1) {
                    $model->coreAttributeNames[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['coreObjectIds'])) {
            if (!empty($map['coreObjectIds'])) {
                $model->coreObjectIds = [];
                $n1 = 0;
                foreach ($map['coreObjectIds'] as $item1) {
                    $model->coreObjectIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['coreObjectType'])) {
            $model->coreObjectType = $map['coreObjectType'];
        }

        if (isset($map['directAnalysisViews'])) {
            if (!empty($map['directAnalysisViews'])) {
                $model->directAnalysisViews = [];
                $n1 = 0;
                foreach ($map['directAnalysisViews'] as $item1) {
                    $model->directAnalysisViews[$n1] = directAnalysisViews::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['directRelations'])) {
            if (!empty($map['directRelations'])) {
                $model->directRelations = [];
                $n1 = 0;
                foreach ($map['directRelations'] as $item1) {
                    $model->directRelations[$n1] = directRelations::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['graphName'])) {
            $model->graphName = $map['graphName'];
        }

        if (isset($map['indirectRelations'])) {
            if (!empty($map['indirectRelations'])) {
                $model->indirectRelations = [];
                $n1 = 0;
                foreach ($map['indirectRelations'] as $item1) {
                    $model->indirectRelations[$n1] = indirectRelations::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['isComplete'])) {
            $model->isComplete = $map['isComplete'];
        }

        if (isset($map['mappingStatus'])) {
            $model->mappingStatus = $map['mappingStatus'];
        }

        if (isset($map['scopeMode'])) {
            $model->scopeMode = $map['scopeMode'];
        }

        return $model;
    }
}
