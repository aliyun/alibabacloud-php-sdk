<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetEntityPortraitStatusResponseBody\dimensions;

class GetEntityPortraitStatusResponseBody extends Model
{
    /**
     * @var dimensions[]
     */
    public $dimensions;

    /**
     * @var int
     */
    public $failedOperations;

    /**
     * @var bool
     */
    public $hasRefreshAlert;

    /**
     * @var bool
     */
    public $initialized;

    /**
     * @var int
     */
    public $pausedMentalModels;

    /**
     * @var int
     */
    public $pendingConsolidation;

    /**
     * @var int
     */
    public $pendingOperations;

    /**
     * @var int
     */
    public $totalDocuments;

    /**
     * @var int
     */
    public $totalNodes;

    /**
     * @var string
     */
    public $workspace;
    protected $_name = [
        'dimensions' => 'dimensions',
        'failedOperations' => 'failedOperations',
        'hasRefreshAlert' => 'hasRefreshAlert',
        'initialized' => 'initialized',
        'pausedMentalModels' => 'pausedMentalModels',
        'pendingConsolidation' => 'pendingConsolidation',
        'pendingOperations' => 'pendingOperations',
        'totalDocuments' => 'totalDocuments',
        'totalNodes' => 'totalNodes',
        'workspace' => 'workspace',
    ];

    public function validate()
    {
        if (\is_array($this->dimensions)) {
            Model::validateArray($this->dimensions);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->dimensions) {
            if (\is_array($this->dimensions)) {
                $res['dimensions'] = [];
                $n1 = 0;
                foreach ($this->dimensions as $item1) {
                    $res['dimensions'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->failedOperations) {
            $res['failedOperations'] = $this->failedOperations;
        }

        if (null !== $this->hasRefreshAlert) {
            $res['hasRefreshAlert'] = $this->hasRefreshAlert;
        }

        if (null !== $this->initialized) {
            $res['initialized'] = $this->initialized;
        }

        if (null !== $this->pausedMentalModels) {
            $res['pausedMentalModels'] = $this->pausedMentalModels;
        }

        if (null !== $this->pendingConsolidation) {
            $res['pendingConsolidation'] = $this->pendingConsolidation;
        }

        if (null !== $this->pendingOperations) {
            $res['pendingOperations'] = $this->pendingOperations;
        }

        if (null !== $this->totalDocuments) {
            $res['totalDocuments'] = $this->totalDocuments;
        }

        if (null !== $this->totalNodes) {
            $res['totalNodes'] = $this->totalNodes;
        }

        if (null !== $this->workspace) {
            $res['workspace'] = $this->workspace;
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
        if (isset($map['dimensions'])) {
            if (!empty($map['dimensions'])) {
                $model->dimensions = [];
                $n1 = 0;
                foreach ($map['dimensions'] as $item1) {
                    $model->dimensions[$n1] = dimensions::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['failedOperations'])) {
            $model->failedOperations = $map['failedOperations'];
        }

        if (isset($map['hasRefreshAlert'])) {
            $model->hasRefreshAlert = $map['hasRefreshAlert'];
        }

        if (isset($map['initialized'])) {
            $model->initialized = $map['initialized'];
        }

        if (isset($map['pausedMentalModels'])) {
            $model->pausedMentalModels = $map['pausedMentalModels'];
        }

        if (isset($map['pendingConsolidation'])) {
            $model->pendingConsolidation = $map['pendingConsolidation'];
        }

        if (isset($map['pendingOperations'])) {
            $model->pendingOperations = $map['pendingOperations'];
        }

        if (isset($map['totalDocuments'])) {
            $model->totalDocuments = $map['totalDocuments'];
        }

        if (isset($map['totalNodes'])) {
            $model->totalNodes = $map['totalNodes'];
        }

        if (isset($map['workspace'])) {
            $model->workspace = $map['workspace'];
        }

        return $model;
    }
}
