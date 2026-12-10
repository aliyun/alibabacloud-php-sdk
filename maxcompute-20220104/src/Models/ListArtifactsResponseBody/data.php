<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListArtifactsResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListArtifactsResponseBody\data\artifacts;

class data extends Model
{
    /**
     * @var artifacts[]
     */
    public $artifacts;

    /**
     * @var int
     */
    public $maxResults;

    /**
     * @var string
     */
    public $nextToken;

    /**
     * @var string
     */
    public $reportContent;

    /**
     * @var bool
     */
    public $sharedSystemTask;
    protected $_name = [
        'artifacts' => 'artifacts',
        'maxResults' => 'maxResults',
        'nextToken' => 'nextToken',
        'reportContent' => 'reportContent',
        'sharedSystemTask' => 'sharedSystemTask',
    ];

    public function validate()
    {
        if (\is_array($this->artifacts)) {
            Model::validateArray($this->artifacts);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->artifacts) {
            if (\is_array($this->artifacts)) {
                $res['artifacts'] = [];
                $n1 = 0;
                foreach ($this->artifacts as $item1) {
                    $res['artifacts'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->maxResults) {
            $res['maxResults'] = $this->maxResults;
        }

        if (null !== $this->nextToken) {
            $res['nextToken'] = $this->nextToken;
        }

        if (null !== $this->reportContent) {
            $res['reportContent'] = $this->reportContent;
        }

        if (null !== $this->sharedSystemTask) {
            $res['sharedSystemTask'] = $this->sharedSystemTask;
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
        if (isset($map['artifacts'])) {
            if (!empty($map['artifacts'])) {
                $model->artifacts = [];
                $n1 = 0;
                foreach ($map['artifacts'] as $item1) {
                    $model->artifacts[$n1] = artifacts::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['maxResults'])) {
            $model->maxResults = $map['maxResults'];
        }

        if (isset($map['nextToken'])) {
            $model->nextToken = $map['nextToken'];
        }

        if (isset($map['reportContent'])) {
            $model->reportContent = $map['reportContent'];
        }

        if (isset($map['sharedSystemTask'])) {
            $model->sharedSystemTask = $map['sharedSystemTask'];
        }

        return $model;
    }
}
