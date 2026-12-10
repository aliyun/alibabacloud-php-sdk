<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\ListFeatureDesignCasesResponseBody\data\items;

use AlibabaCloud\Dara\Model;

class caseRef extends Model
{
    /**
     * @var int
     */
    public $caseId;

    /**
     * @var int
     */
    public $caseVersion;

    /**
     * @var string
     */
    public $contentDigest;

    /**
     * @var string
     */
    public $gitCommit;

    /**
     * @var string
     */
    public $gitPath;

    /**
     * @var string
     */
    public $workspaceId;
    protected $_name = [
        'caseId' => 'CaseId',
        'caseVersion' => 'CaseVersion',
        'contentDigest' => 'ContentDigest',
        'gitCommit' => 'GitCommit',
        'gitPath' => 'GitPath',
        'workspaceId' => 'WorkspaceId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->caseId) {
            $res['CaseId'] = $this->caseId;
        }

        if (null !== $this->caseVersion) {
            $res['CaseVersion'] = $this->caseVersion;
        }

        if (null !== $this->contentDigest) {
            $res['ContentDigest'] = $this->contentDigest;
        }

        if (null !== $this->gitCommit) {
            $res['GitCommit'] = $this->gitCommit;
        }

        if (null !== $this->gitPath) {
            $res['GitPath'] = $this->gitPath;
        }

        if (null !== $this->workspaceId) {
            $res['WorkspaceId'] = $this->workspaceId;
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
        if (isset($map['CaseId'])) {
            $model->caseId = $map['CaseId'];
        }

        if (isset($map['CaseVersion'])) {
            $model->caseVersion = $map['CaseVersion'];
        }

        if (isset($map['ContentDigest'])) {
            $model->contentDigest = $map['ContentDigest'];
        }

        if (isset($map['GitCommit'])) {
            $model->gitCommit = $map['GitCommit'];
        }

        if (isset($map['GitPath'])) {
            $model->gitPath = $map['GitPath'];
        }

        if (isset($map['WorkspaceId'])) {
            $model->workspaceId = $map['WorkspaceId'];
        }

        return $model;
    }
}
