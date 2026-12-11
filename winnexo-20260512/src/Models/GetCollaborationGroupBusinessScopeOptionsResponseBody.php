<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WinNexo\V20260512\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\WinNexo\V20260512\Models\GetCollaborationGroupBusinessScopeOptionsResponseBody\attributeOptions;
use AlibabaCloud\SDK\WinNexo\V20260512\Models\GetCollaborationGroupBusinessScopeOptionsResponseBody\directAnalysisViews;
use AlibabaCloud\SDK\WinNexo\V20260512\Models\GetCollaborationGroupBusinessScopeOptionsResponseBody\directRelations;
use AlibabaCloud\SDK\WinNexo\V20260512\Models\GetCollaborationGroupBusinessScopeOptionsResponseBody\graphs;
use AlibabaCloud\SDK\WinNexo\V20260512\Models\GetCollaborationGroupBusinessScopeOptionsResponseBody\indirectRelations;
use AlibabaCloud\SDK\WinNexo\V20260512\Models\GetCollaborationGroupBusinessScopeOptionsResponseBody\objectTypes;

class GetCollaborationGroupBusinessScopeOptionsResponseBody extends Model
{
    /**
     * @var attributeOptions[]
     */
    public $attributeOptions;

    /**
     * @var string
     */
    public $code;

    /**
     * @var directAnalysisViews[]
     */
    public $directAnalysisViews;

    /**
     * @var directRelations[]
     */
    public $directRelations;

    /**
     * @var graphs[]
     */
    public $graphs;

    /**
     * @var indirectRelations[]
     */
    public $indirectRelations;

    /**
     * @var string
     */
    public $message;

    /**
     * @var objectTypes[]
     */
    public $objectTypes;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'attributeOptions' => 'attributeOptions',
        'code' => 'code',
        'directAnalysisViews' => 'directAnalysisViews',
        'directRelations' => 'directRelations',
        'graphs' => 'graphs',
        'indirectRelations' => 'indirectRelations',
        'message' => 'message',
        'objectTypes' => 'objectTypes',
        'requestId' => 'requestId',
    ];

    public function validate()
    {
        if (\is_array($this->attributeOptions)) {
            Model::validateArray($this->attributeOptions);
        }
        if (\is_array($this->directAnalysisViews)) {
            Model::validateArray($this->directAnalysisViews);
        }
        if (\is_array($this->directRelations)) {
            Model::validateArray($this->directRelations);
        }
        if (\is_array($this->graphs)) {
            Model::validateArray($this->graphs);
        }
        if (\is_array($this->indirectRelations)) {
            Model::validateArray($this->indirectRelations);
        }
        if (\is_array($this->objectTypes)) {
            Model::validateArray($this->objectTypes);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->attributeOptions) {
            if (\is_array($this->attributeOptions)) {
                $res['attributeOptions'] = [];
                $n1 = 0;
                foreach ($this->attributeOptions as $item1) {
                    $res['attributeOptions'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->code) {
            $res['code'] = $this->code;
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

        if (null !== $this->graphs) {
            if (\is_array($this->graphs)) {
                $res['graphs'] = [];
                $n1 = 0;
                foreach ($this->graphs as $item1) {
                    $res['graphs'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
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

        if (null !== $this->message) {
            $res['message'] = $this->message;
        }

        if (null !== $this->objectTypes) {
            if (\is_array($this->objectTypes)) {
                $res['objectTypes'] = [];
                $n1 = 0;
                foreach ($this->objectTypes as $item1) {
                    $res['objectTypes'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->requestId) {
            $res['requestId'] = $this->requestId;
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
        if (isset($map['attributeOptions'])) {
            if (!empty($map['attributeOptions'])) {
                $model->attributeOptions = [];
                $n1 = 0;
                foreach ($map['attributeOptions'] as $item1) {
                    $model->attributeOptions[$n1] = attributeOptions::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['code'])) {
            $model->code = $map['code'];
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

        if (isset($map['graphs'])) {
            if (!empty($map['graphs'])) {
                $model->graphs = [];
                $n1 = 0;
                foreach ($map['graphs'] as $item1) {
                    $model->graphs[$n1] = graphs::fromMap($item1);
                    ++$n1;
                }
            }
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

        if (isset($map['message'])) {
            $model->message = $map['message'];
        }

        if (isset($map['objectTypes'])) {
            if (!empty($map['objectTypes'])) {
                $model->objectTypes = [];
                $n1 = 0;
                foreach ($map['objectTypes'] as $item1) {
                    $model->objectTypes[$n1] = objectTypes::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['requestId'])) {
            $model->requestId = $map['requestId'];
        }

        return $model;
    }
}
