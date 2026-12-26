<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\APIG\V20240327\Models\PreviewAiModelSourceModelEndpointsResponseBody\data;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\APIG\V20240327\Models\PreviewAiModelSourceModelEndpointsResponseBody\data\items\added;
use AlibabaCloud\SDK\APIG\V20240327\Models\PreviewAiModelSourceModelEndpointsResponseBody\data\items\availablePaths;
use AlibabaCloud\SDK\APIG\V20240327\Models\PreviewAiModelSourceModelEndpointsResponseBody\data\items\references;
use AlibabaCloud\SDK\APIG\V20240327\Models\PreviewAiModelSourceModelEndpointsResponseBody\data\items\removed;

class items extends Model
{
    /**
     * @var added[]
     */
    public $added;

    /**
     * @var availablePaths[]
     */
    public $availablePaths;

    /**
     * @var string
     */
    public $endpointBasis;

    /**
     * @var int
     */
    public $endpointSchemaVersion;

    /**
     * @var string
     */
    public $messagesMode;

    /**
     * @var bool
     */
    public $messagesModeChanged;

    /**
     * @var string
     */
    public $messagesReason;

    /**
     * @var string
     */
    public $modelCardId;

    /**
     * @var string
     */
    public $modelName;

    /**
     * @var references[]
     */
    public $references;

    /**
     * @var removed[]
     */
    public $removed;

    /**
     * @var int
     */
    public $version;
    protected $_name = [
        'added' => 'added',
        'availablePaths' => 'availablePaths',
        'endpointBasis' => 'endpointBasis',
        'endpointSchemaVersion' => 'endpointSchemaVersion',
        'messagesMode' => 'messagesMode',
        'messagesModeChanged' => 'messagesModeChanged',
        'messagesReason' => 'messagesReason',
        'modelCardId' => 'modelCardId',
        'modelName' => 'modelName',
        'references' => 'references',
        'removed' => 'removed',
        'version' => 'version',
    ];

    public function validate()
    {
        if (\is_array($this->added)) {
            Model::validateArray($this->added);
        }
        if (\is_array($this->availablePaths)) {
            Model::validateArray($this->availablePaths);
        }
        if (\is_array($this->references)) {
            Model::validateArray($this->references);
        }
        if (\is_array($this->removed)) {
            Model::validateArray($this->removed);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->added) {
            if (\is_array($this->added)) {
                $res['added'] = [];
                $n1 = 0;
                foreach ($this->added as $item1) {
                    $res['added'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->availablePaths) {
            if (\is_array($this->availablePaths)) {
                $res['availablePaths'] = [];
                $n1 = 0;
                foreach ($this->availablePaths as $item1) {
                    $res['availablePaths'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->endpointBasis) {
            $res['endpointBasis'] = $this->endpointBasis;
        }

        if (null !== $this->endpointSchemaVersion) {
            $res['endpointSchemaVersion'] = $this->endpointSchemaVersion;
        }

        if (null !== $this->messagesMode) {
            $res['messagesMode'] = $this->messagesMode;
        }

        if (null !== $this->messagesModeChanged) {
            $res['messagesModeChanged'] = $this->messagesModeChanged;
        }

        if (null !== $this->messagesReason) {
            $res['messagesReason'] = $this->messagesReason;
        }

        if (null !== $this->modelCardId) {
            $res['modelCardId'] = $this->modelCardId;
        }

        if (null !== $this->modelName) {
            $res['modelName'] = $this->modelName;
        }

        if (null !== $this->references) {
            if (\is_array($this->references)) {
                $res['references'] = [];
                $n1 = 0;
                foreach ($this->references as $item1) {
                    $res['references'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->removed) {
            if (\is_array($this->removed)) {
                $res['removed'] = [];
                $n1 = 0;
                foreach ($this->removed as $item1) {
                    $res['removed'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->version) {
            $res['version'] = $this->version;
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
        if (isset($map['added'])) {
            if (!empty($map['added'])) {
                $model->added = [];
                $n1 = 0;
                foreach ($map['added'] as $item1) {
                    $model->added[$n1] = added::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['availablePaths'])) {
            if (!empty($map['availablePaths'])) {
                $model->availablePaths = [];
                $n1 = 0;
                foreach ($map['availablePaths'] as $item1) {
                    $model->availablePaths[$n1] = availablePaths::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['endpointBasis'])) {
            $model->endpointBasis = $map['endpointBasis'];
        }

        if (isset($map['endpointSchemaVersion'])) {
            $model->endpointSchemaVersion = $map['endpointSchemaVersion'];
        }

        if (isset($map['messagesMode'])) {
            $model->messagesMode = $map['messagesMode'];
        }

        if (isset($map['messagesModeChanged'])) {
            $model->messagesModeChanged = $map['messagesModeChanged'];
        }

        if (isset($map['messagesReason'])) {
            $model->messagesReason = $map['messagesReason'];
        }

        if (isset($map['modelCardId'])) {
            $model->modelCardId = $map['modelCardId'];
        }

        if (isset($map['modelName'])) {
            $model->modelName = $map['modelName'];
        }

        if (isset($map['references'])) {
            if (!empty($map['references'])) {
                $model->references = [];
                $n1 = 0;
                foreach ($map['references'] as $item1) {
                    $model->references[$n1] = references::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['removed'])) {
            if (!empty($map['removed'])) {
                $model->removed = [];
                $n1 = 0;
                foreach ($map['removed'] as $item1) {
                    $model->removed[$n1] = removed::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['version'])) {
            $model->version = $map['version'];
        }

        return $model;
    }
}
