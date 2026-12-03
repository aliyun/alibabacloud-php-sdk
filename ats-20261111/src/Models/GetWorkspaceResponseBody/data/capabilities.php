<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\GetWorkspaceResponseBody\data;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetWorkspaceResponseBody\data\capabilities\objectTypes;

class capabilities extends Model
{
    /**
     * @var string[]
     */
    public $actions;

    /**
     * @var objectTypes[]
     */
    public $objectTypes;

    /**
     * @var string
     */
    public $protocolVersion;

    /**
     * @var int
     */
    public $runtimeInputVersion;

    /**
     * @var bool
     */
    public $supportsEventResume;

    /**
     * @var string[]
     */
    public $uploadPurposes;
    protected $_name = [
        'actions' => 'Actions',
        'objectTypes' => 'ObjectTypes',
        'protocolVersion' => 'ProtocolVersion',
        'runtimeInputVersion' => 'RuntimeInputVersion',
        'supportsEventResume' => 'SupportsEventResume',
        'uploadPurposes' => 'UploadPurposes',
    ];

    public function validate()
    {
        if (\is_array($this->actions)) {
            Model::validateArray($this->actions);
        }
        if (\is_array($this->objectTypes)) {
            Model::validateArray($this->objectTypes);
        }
        if (\is_array($this->uploadPurposes)) {
            Model::validateArray($this->uploadPurposes);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->actions) {
            if (\is_array($this->actions)) {
                $res['Actions'] = [];
                $n1 = 0;
                foreach ($this->actions as $item1) {
                    $res['Actions'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->objectTypes) {
            if (\is_array($this->objectTypes)) {
                $res['ObjectTypes'] = [];
                $n1 = 0;
                foreach ($this->objectTypes as $item1) {
                    $res['ObjectTypes'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->protocolVersion) {
            $res['ProtocolVersion'] = $this->protocolVersion;
        }

        if (null !== $this->runtimeInputVersion) {
            $res['RuntimeInputVersion'] = $this->runtimeInputVersion;
        }

        if (null !== $this->supportsEventResume) {
            $res['SupportsEventResume'] = $this->supportsEventResume;
        }

        if (null !== $this->uploadPurposes) {
            if (\is_array($this->uploadPurposes)) {
                $res['UploadPurposes'] = [];
                $n1 = 0;
                foreach ($this->uploadPurposes as $item1) {
                    $res['UploadPurposes'][$n1] = $item1;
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
        if (isset($map['Actions'])) {
            if (!empty($map['Actions'])) {
                $model->actions = [];
                $n1 = 0;
                foreach ($map['Actions'] as $item1) {
                    $model->actions[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['ObjectTypes'])) {
            if (!empty($map['ObjectTypes'])) {
                $model->objectTypes = [];
                $n1 = 0;
                foreach ($map['ObjectTypes'] as $item1) {
                    $model->objectTypes[$n1] = objectTypes::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['ProtocolVersion'])) {
            $model->protocolVersion = $map['ProtocolVersion'];
        }

        if (isset($map['RuntimeInputVersion'])) {
            $model->runtimeInputVersion = $map['RuntimeInputVersion'];
        }

        if (isset($map['SupportsEventResume'])) {
            $model->supportsEventResume = $map['SupportsEventResume'];
        }

        if (isset($map['UploadPurposes'])) {
            if (!empty($map['UploadPurposes'])) {
                $model->uploadPurposes = [];
                $n1 = 0;
                foreach ($map['UploadPurposes'] as $item1) {
                    $model->uploadPurposes[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
