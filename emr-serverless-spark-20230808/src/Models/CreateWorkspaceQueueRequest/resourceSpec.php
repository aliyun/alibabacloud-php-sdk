<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\CreateWorkspaceQueueRequest;

use AlibabaCloud\Dara\Model;

class resourceSpec extends Model
{
    /**
     * @var int
     */
    public $cu;

    /**
     * @var bool
     */
    public $exclusive;

    /**
     * @var int
     */
    public $gpu;

    /**
     * @var int
     */
    public $gpuMachineNum;

    /**
     * @var int
     */
    public $maxCu;

    /**
     * @var int
     */
    public $minCu;
    protected $_name = [
        'cu' => 'cu',
        'exclusive' => 'exclusive',
        'gpu' => 'gpu',
        'gpuMachineNum' => 'gpuMachineNum',
        'maxCu' => 'maxCu',
        'minCu' => 'minCu',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->cu) {
            $res['cu'] = $this->cu;
        }

        if (null !== $this->exclusive) {
            $res['exclusive'] = $this->exclusive;
        }

        if (null !== $this->gpu) {
            $res['gpu'] = $this->gpu;
        }

        if (null !== $this->gpuMachineNum) {
            $res['gpuMachineNum'] = $this->gpuMachineNum;
        }

        if (null !== $this->maxCu) {
            $res['maxCu'] = $this->maxCu;
        }

        if (null !== $this->minCu) {
            $res['minCu'] = $this->minCu;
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
        if (isset($map['cu'])) {
            $model->cu = $map['cu'];
        }

        if (isset($map['exclusive'])) {
            $model->exclusive = $map['exclusive'];
        }

        if (isset($map['gpu'])) {
            $model->gpu = $map['gpu'];
        }

        if (isset($map['gpuMachineNum'])) {
            $model->gpuMachineNum = $map['gpuMachineNum'];
        }

        if (isset($map['maxCu'])) {
            $model->maxCu = $map['maxCu'];
        }

        if (isset($map['minCu'])) {
            $model->minCu = $map['minCu'];
        }

        return $model;
    }
}
