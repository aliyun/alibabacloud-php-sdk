<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WinNexo\V20260512\Models;

use AlibabaCloud\Dara\Model;

class GetAgentResponseBody extends Model
{
    /**
     * @var string
     */
    public $agentId;

    /**
     * @var string
     */
    public $authMode;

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
     * @var string
     */
    public $code;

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
    public $gmtCreate;

    /**
     * @var string
     */
    public $gmtModified;

    /**
     * @var string
     */
    public $graphName;

    /**
     * @var bool
     */
    public $isActive;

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
    public $message;

    /**
     * @var string
     */
    public $operatingObjectName;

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
     * @var string
     */
    public $requestId;

    /**
     * @var string[]
     */
    public $skills;
    protected $_name = [
        'agentId' => 'agentId',
        'authMode' => 'authMode',
        'avatarUrl' => 'avatarUrl',
        'businessAnalysis' => 'businessAnalysis',
        'businessLogics' => 'businessLogics',
        'code' => 'code',
        'connectionCodes' => 'connectionCodes',
        'departmentId' => 'departmentId',
        'description' => 'description',
        'displayName' => 'displayName',
        'gmtCreate' => 'gmtCreate',
        'gmtModified' => 'gmtModified',
        'graphName' => 'graphName',
        'isActive' => 'isActive',
        'jobDescription' => 'jobDescription',
        'linkedDirectories' => 'linkedDirectories',
        'message' => 'message',
        'operatingObjectName' => 'operatingObjectName',
        'primaryObjectType' => 'primaryObjectType',
        'recommendedSkills' => 'recommendedSkills',
        'relationObjectTypes' => 'relationObjectTypes',
        'requestId' => 'requestId',
        'skills' => 'skills',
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

        if (null !== $this->authMode) {
            $res['authMode'] = $this->authMode;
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

        if (null !== $this->code) {
            $res['code'] = $this->code;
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

        if (null !== $this->gmtCreate) {
            $res['gmtCreate'] = $this->gmtCreate;
        }

        if (null !== $this->gmtModified) {
            $res['gmtModified'] = $this->gmtModified;
        }

        if (null !== $this->graphName) {
            $res['graphName'] = $this->graphName;
        }

        if (null !== $this->isActive) {
            $res['isActive'] = $this->isActive;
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

        if (null !== $this->message) {
            $res['message'] = $this->message;
        }

        if (null !== $this->operatingObjectName) {
            $res['operatingObjectName'] = $this->operatingObjectName;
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

        if (null !== $this->requestId) {
            $res['requestId'] = $this->requestId;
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

        if (isset($map['authMode'])) {
            $model->authMode = $map['authMode'];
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

        if (isset($map['code'])) {
            $model->code = $map['code'];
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

        if (isset($map['gmtCreate'])) {
            $model->gmtCreate = $map['gmtCreate'];
        }

        if (isset($map['gmtModified'])) {
            $model->gmtModified = $map['gmtModified'];
        }

        if (isset($map['graphName'])) {
            $model->graphName = $map['graphName'];
        }

        if (isset($map['isActive'])) {
            $model->isActive = $map['isActive'];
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

        if (isset($map['message'])) {
            $model->message = $map['message'];
        }

        if (isset($map['operatingObjectName'])) {
            $model->operatingObjectName = $map['operatingObjectName'];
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

        if (isset($map['requestId'])) {
            $model->requestId = $map['requestId'];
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

        return $model;
    }
}
