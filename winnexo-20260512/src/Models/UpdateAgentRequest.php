<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WinNexo\V20260512\Models;

use AlibabaCloud\Dara\Model;

class UpdateAgentRequest extends Model
{
    /**
     * @var string
     */
    public $agentId;

    /**
     * @var string
     */
    public $appToken;

    /**
     * @var string
     */
    public $avatarUrl;

    /**
     * @var string[]
     */
    public $businessAnalysis;

    /**
     * @var string[]
     */
    public $businessLogics;

    /**
     * @var bool
     */
    public $clearDepartment;

    /**
     * @var string[]
     */
    public $connectionCodes;

    /**
     * @var string
     */
    public $departmentId;

    /**
     * @var string
     */
    public $description;

    /**
     * @var string
     */
    public $displayName;

    /**
     * @var string
     */
    public $graphName;

    /**
     * @var string
     */
    public $jobDescription;

    /**
     * @var string[]
     */
    public $linkedDirectories;

    /**
     * @var string
     */
    public $opsUserCode;

    /**
     * @var string
     */
    public $opsUserId;

    /**
     * @var string
     */
    public $primaryObjectType;

    /**
     * @var string[]
     */
    public $recommendedSkills;

    /**
     * @var string[]
     */
    public $relationObjectTypes;

    /**
     * @var string[]
     */
    public $skills;

    /**
     * @var string
     */
    public $tenantId;
    protected $_name = [
        'agentId' => 'agentId',
        'appToken' => 'appToken',
        'avatarUrl' => 'avatarUrl',
        'businessAnalysis' => 'businessAnalysis',
        'businessLogics' => 'businessLogics',
        'clearDepartment' => 'clearDepartment',
        'connectionCodes' => 'connectionCodes',
        'departmentId' => 'departmentId',
        'description' => 'description',
        'displayName' => 'displayName',
        'graphName' => 'graphName',
        'jobDescription' => 'jobDescription',
        'linkedDirectories' => 'linkedDirectories',
        'opsUserCode' => 'opsUserCode',
        'opsUserId' => 'opsUserId',
        'primaryObjectType' => 'primaryObjectType',
        'recommendedSkills' => 'recommendedSkills',
        'relationObjectTypes' => 'relationObjectTypes',
        'skills' => 'skills',
        'tenantId' => 'tenantId',
    ];

    public function validate()
    {
        if (\is_array($this->businessAnalysis)) {
            Model::validateArray($this->businessAnalysis);
        }
        if (\is_array($this->businessLogics)) {
            Model::validateArray($this->businessLogics);
        }
        if (\is_array($this->connectionCodes)) {
            Model::validateArray($this->connectionCodes);
        }
        if (\is_array($this->linkedDirectories)) {
            Model::validateArray($this->linkedDirectories);
        }
        if (\is_array($this->recommendedSkills)) {
            Model::validateArray($this->recommendedSkills);
        }
        if (\is_array($this->relationObjectTypes)) {
            Model::validateArray($this->relationObjectTypes);
        }
        if (\is_array($this->skills)) {
            Model::validateArray($this->skills);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->agentId) {
            $res['agentId'] = $this->agentId;
        }

        if (null !== $this->appToken) {
            $res['appToken'] = $this->appToken;
        }

        if (null !== $this->avatarUrl) {
            $res['avatarUrl'] = $this->avatarUrl;
        }

        if (null !== $this->businessAnalysis) {
            if (\is_array($this->businessAnalysis)) {
                $res['businessAnalysis'] = [];
                $n1 = 0;
                foreach ($this->businessAnalysis as $item1) {
                    $res['businessAnalysis'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->businessLogics) {
            if (\is_array($this->businessLogics)) {
                $res['businessLogics'] = [];
                $n1 = 0;
                foreach ($this->businessLogics as $item1) {
                    $res['businessLogics'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->clearDepartment) {
            $res['clearDepartment'] = $this->clearDepartment;
        }

        if (null !== $this->connectionCodes) {
            if (\is_array($this->connectionCodes)) {
                $res['connectionCodes'] = [];
                $n1 = 0;
                foreach ($this->connectionCodes as $item1) {
                    $res['connectionCodes'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->departmentId) {
            $res['departmentId'] = $this->departmentId;
        }

        if (null !== $this->description) {
            $res['description'] = $this->description;
        }

        if (null !== $this->displayName) {
            $res['displayName'] = $this->displayName;
        }

        if (null !== $this->graphName) {
            $res['graphName'] = $this->graphName;
        }

        if (null !== $this->jobDescription) {
            $res['jobDescription'] = $this->jobDescription;
        }

        if (null !== $this->linkedDirectories) {
            if (\is_array($this->linkedDirectories)) {
                $res['linkedDirectories'] = [];
                $n1 = 0;
                foreach ($this->linkedDirectories as $item1) {
                    $res['linkedDirectories'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->opsUserCode) {
            $res['opsUserCode'] = $this->opsUserCode;
        }

        if (null !== $this->opsUserId) {
            $res['opsUserId'] = $this->opsUserId;
        }

        if (null !== $this->primaryObjectType) {
            $res['primaryObjectType'] = $this->primaryObjectType;
        }

        if (null !== $this->recommendedSkills) {
            if (\is_array($this->recommendedSkills)) {
                $res['recommendedSkills'] = [];
                $n1 = 0;
                foreach ($this->recommendedSkills as $item1) {
                    $res['recommendedSkills'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->relationObjectTypes) {
            if (\is_array($this->relationObjectTypes)) {
                $res['relationObjectTypes'] = [];
                $n1 = 0;
                foreach ($this->relationObjectTypes as $item1) {
                    $res['relationObjectTypes'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->skills) {
            if (\is_array($this->skills)) {
                $res['skills'] = [];
                $n1 = 0;
                foreach ($this->skills as $item1) {
                    $res['skills'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->tenantId) {
            $res['tenantId'] = $this->tenantId;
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
        if (isset($map['agentId'])) {
            $model->agentId = $map['agentId'];
        }

        if (isset($map['appToken'])) {
            $model->appToken = $map['appToken'];
        }

        if (isset($map['avatarUrl'])) {
            $model->avatarUrl = $map['avatarUrl'];
        }

        if (isset($map['businessAnalysis'])) {
            if (!empty($map['businessAnalysis'])) {
                $model->businessAnalysis = [];
                $n1 = 0;
                foreach ($map['businessAnalysis'] as $item1) {
                    $model->businessAnalysis[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['businessLogics'])) {
            if (!empty($map['businessLogics'])) {
                $model->businessLogics = [];
                $n1 = 0;
                foreach ($map['businessLogics'] as $item1) {
                    $model->businessLogics[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['clearDepartment'])) {
            $model->clearDepartment = $map['clearDepartment'];
        }

        if (isset($map['connectionCodes'])) {
            if (!empty($map['connectionCodes'])) {
                $model->connectionCodes = [];
                $n1 = 0;
                foreach ($map['connectionCodes'] as $item1) {
                    $model->connectionCodes[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['departmentId'])) {
            $model->departmentId = $map['departmentId'];
        }

        if (isset($map['description'])) {
            $model->description = $map['description'];
        }

        if (isset($map['displayName'])) {
            $model->displayName = $map['displayName'];
        }

        if (isset($map['graphName'])) {
            $model->graphName = $map['graphName'];
        }

        if (isset($map['jobDescription'])) {
            $model->jobDescription = $map['jobDescription'];
        }

        if (isset($map['linkedDirectories'])) {
            if (!empty($map['linkedDirectories'])) {
                $model->linkedDirectories = [];
                $n1 = 0;
                foreach ($map['linkedDirectories'] as $item1) {
                    $model->linkedDirectories[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['opsUserCode'])) {
            $model->opsUserCode = $map['opsUserCode'];
        }

        if (isset($map['opsUserId'])) {
            $model->opsUserId = $map['opsUserId'];
        }

        if (isset($map['primaryObjectType'])) {
            $model->primaryObjectType = $map['primaryObjectType'];
        }

        if (isset($map['recommendedSkills'])) {
            if (!empty($map['recommendedSkills'])) {
                $model->recommendedSkills = [];
                $n1 = 0;
                foreach ($map['recommendedSkills'] as $item1) {
                    $model->recommendedSkills[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['relationObjectTypes'])) {
            if (!empty($map['relationObjectTypes'])) {
                $model->relationObjectTypes = [];
                $n1 = 0;
                foreach ($map['relationObjectTypes'] as $item1) {
                    $model->relationObjectTypes[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['skills'])) {
            if (!empty($map['skills'])) {
                $model->skills = [];
                $n1 = 0;
                foreach ($map['skills'] as $item1) {
                    $model->skills[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['tenantId'])) {
            $model->tenantId = $map['tenantId'];
        }

        return $model;
    }
}
