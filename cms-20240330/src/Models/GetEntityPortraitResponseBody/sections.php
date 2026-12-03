<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models\GetEntityPortraitResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetEntityPortraitResponseBody\sections\sourceDocuments;

class sections extends Model
{
    /**
     * @var string
     */
    public $content;

    /**
     * @var string
     */
    public $context;

    /**
     * @var string
     */
    public $dimension;

    /**
     * @var string
     */
    public $extractionStatus;

    /**
     * @var string[]
     */
    public $factTypes;

    /**
     * @var bool
     */
    public $isStale;

    /**
     * @var string
     */
    public $lastMemorySeenAt;

    /**
     * @var string
     */
    public $lastRefreshedAt;

    /**
     * @var string
     */
    public $name;

    /**
     * @var bool
     */
    public $refreshPaused;

    /**
     * @var sourceDocuments[]
     */
    public $sourceDocuments;

    /**
     * @var mixed[]
     */
    public $structuredOutput;

    /**
     * @var string[]
     */
    public $tags;

    /**
     * @var string[]
     */
    public $unconsolidatedUpdates;
    protected $_name = [
        'content' => 'content',
        'context' => 'context',
        'dimension' => 'dimension',
        'extractionStatus' => 'extractionStatus',
        'factTypes' => 'factTypes',
        'isStale' => 'isStale',
        'lastMemorySeenAt' => 'lastMemorySeenAt',
        'lastRefreshedAt' => 'lastRefreshedAt',
        'name' => 'name',
        'refreshPaused' => 'refreshPaused',
        'sourceDocuments' => 'sourceDocuments',
        'structuredOutput' => 'structuredOutput',
        'tags' => 'tags',
        'unconsolidatedUpdates' => 'unconsolidatedUpdates',
    ];

    public function validate()
    {
        if (\is_array($this->factTypes)) {
            Model::validateArray($this->factTypes);
        }
        if (\is_array($this->sourceDocuments)) {
            Model::validateArray($this->sourceDocuments);
        }
        if (\is_array($this->structuredOutput)) {
            Model::validateArray($this->structuredOutput);
        }
        if (\is_array($this->tags)) {
            Model::validateArray($this->tags);
        }
        if (\is_array($this->unconsolidatedUpdates)) {
            Model::validateArray($this->unconsolidatedUpdates);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->content) {
            $res['content'] = $this->content;
        }

        if (null !== $this->context) {
            $res['context'] = $this->context;
        }

        if (null !== $this->dimension) {
            $res['dimension'] = $this->dimension;
        }

        if (null !== $this->extractionStatus) {
            $res['extractionStatus'] = $this->extractionStatus;
        }

        if (null !== $this->factTypes) {
            if (\is_array($this->factTypes)) {
                $res['factTypes'] = [];
                $n1 = 0;
                foreach ($this->factTypes as $item1) {
                    $res['factTypes'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->isStale) {
            $res['isStale'] = $this->isStale;
        }

        if (null !== $this->lastMemorySeenAt) {
            $res['lastMemorySeenAt'] = $this->lastMemorySeenAt;
        }

        if (null !== $this->lastRefreshedAt) {
            $res['lastRefreshedAt'] = $this->lastRefreshedAt;
        }

        if (null !== $this->name) {
            $res['name'] = $this->name;
        }

        if (null !== $this->refreshPaused) {
            $res['refreshPaused'] = $this->refreshPaused;
        }

        if (null !== $this->sourceDocuments) {
            if (\is_array($this->sourceDocuments)) {
                $res['sourceDocuments'] = [];
                $n1 = 0;
                foreach ($this->sourceDocuments as $item1) {
                    $res['sourceDocuments'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->structuredOutput) {
            if (\is_array($this->structuredOutput)) {
                $res['structuredOutput'] = [];
                foreach ($this->structuredOutput as $key1 => $value1) {
                    $res['structuredOutput'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->tags) {
            if (\is_array($this->tags)) {
                $res['tags'] = [];
                $n1 = 0;
                foreach ($this->tags as $item1) {
                    $res['tags'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->unconsolidatedUpdates) {
            if (\is_array($this->unconsolidatedUpdates)) {
                $res['unconsolidatedUpdates'] = [];
                $n1 = 0;
                foreach ($this->unconsolidatedUpdates as $item1) {
                    $res['unconsolidatedUpdates'][$n1] = $item1;
                    ++$n1;
                }
            }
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
        if (isset($map['content'])) {
            $model->content = $map['content'];
        }

        if (isset($map['context'])) {
            $model->context = $map['context'];
        }

        if (isset($map['dimension'])) {
            $model->dimension = $map['dimension'];
        }

        if (isset($map['extractionStatus'])) {
            $model->extractionStatus = $map['extractionStatus'];
        }

        if (isset($map['factTypes'])) {
            if (!empty($map['factTypes'])) {
                $model->factTypes = [];
                $n1 = 0;
                foreach ($map['factTypes'] as $item1) {
                    $model->factTypes[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['isStale'])) {
            $model->isStale = $map['isStale'];
        }

        if (isset($map['lastMemorySeenAt'])) {
            $model->lastMemorySeenAt = $map['lastMemorySeenAt'];
        }

        if (isset($map['lastRefreshedAt'])) {
            $model->lastRefreshedAt = $map['lastRefreshedAt'];
        }

        if (isset($map['name'])) {
            $model->name = $map['name'];
        }

        if (isset($map['refreshPaused'])) {
            $model->refreshPaused = $map['refreshPaused'];
        }

        if (isset($map['sourceDocuments'])) {
            if (!empty($map['sourceDocuments'])) {
                $model->sourceDocuments = [];
                $n1 = 0;
                foreach ($map['sourceDocuments'] as $item1) {
                    $model->sourceDocuments[$n1] = sourceDocuments::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['structuredOutput'])) {
            if (!empty($map['structuredOutput'])) {
                $model->structuredOutput = [];
                foreach ($map['structuredOutput'] as $key1 => $value1) {
                    $model->structuredOutput[$key1] = $value1;
                }
            }
        }

        if (isset($map['tags'])) {
            if (!empty($map['tags'])) {
                $model->tags = [];
                $n1 = 0;
                foreach ($map['tags'] as $item1) {
                    $model->tags[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['unconsolidatedUpdates'])) {
            if (!empty($map['unconsolidatedUpdates'])) {
                $model->unconsolidatedUpdates = [];
                $n1 = 0;
                foreach ($map['unconsolidatedUpdates'] as $item1) {
                    $model->unconsolidatedUpdates[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
