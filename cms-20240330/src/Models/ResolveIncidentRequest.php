<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class ResolveIncidentRequest extends Model
{
    /**
     * @var string
     */
    public $operatorContactId;

    /**
     * @var string
     */
    public $operatorName;

    /**
     * @var string
     */
    public $rootCauseCategory;

    /**
     * @var string
     */
    public $solution;

    /**
     * @var string
     */
    public $workspace;
    protected $_name = [
        'operatorContactId' => 'operatorContactId',
        'operatorName' => 'operatorName',
        'rootCauseCategory' => 'rootCauseCategory',
        'solution' => 'solution',
        'workspace' => 'workspace',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->operatorContactId) {
            $res['operatorContactId'] = $this->operatorContactId;
        }

        if (null !== $this->operatorName) {
            $res['operatorName'] = $this->operatorName;
        }

        if (null !== $this->rootCauseCategory) {
            $res['rootCauseCategory'] = $this->rootCauseCategory;
        }

        if (null !== $this->solution) {
            $res['solution'] = $this->solution;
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
        if (isset($map['operatorContactId'])) {
            $model->operatorContactId = $map['operatorContactId'];
        }

        if (isset($map['operatorName'])) {
            $model->operatorName = $map['operatorName'];
        }

        if (isset($map['rootCauseCategory'])) {
            $model->rootCauseCategory = $map['rootCauseCategory'];
        }

        if (isset($map['solution'])) {
            $model->solution = $map['solution'];
        }

        if (isset($map['workspace'])) {
            $model->workspace = $map['workspace'];
        }

        return $model;
    }
}
