<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataworkspublic\V20240518\Models\GetAgentSessionArtifactMetaRequest;

use AlibabaCloud\Dara\Model;

class params extends Model
{
    /**
     * @var string
     */
    public $artifactPath;

    /**
     * @var bool
     */
    public $includeContent;

    /**
     * @var bool
     */
    public $includeDownloadUrl;

    /**
     * @var string
     */
    public $sessionId;
    protected $_name = [
        'artifactPath' => 'ArtifactPath',
        'includeContent' => 'IncludeContent',
        'includeDownloadUrl' => 'IncludeDownloadUrl',
        'sessionId' => 'SessionId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->artifactPath) {
            $res['ArtifactPath'] = $this->artifactPath;
        }

        if (null !== $this->includeContent) {
            $res['IncludeContent'] = $this->includeContent;
        }

        if (null !== $this->includeDownloadUrl) {
            $res['IncludeDownloadUrl'] = $this->includeDownloadUrl;
        }

        if (null !== $this->sessionId) {
            $res['SessionId'] = $this->sessionId;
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
        if (isset($map['ArtifactPath'])) {
            $model->artifactPath = $map['ArtifactPath'];
        }

        if (isset($map['IncludeContent'])) {
            $model->includeContent = $map['IncludeContent'];
        }

        if (isset($map['IncludeDownloadUrl'])) {
            $model->includeDownloadUrl = $map['IncludeDownloadUrl'];
        }

        if (isset($map['SessionId'])) {
            $model->sessionId = $map['SessionId'];
        }

        return $model;
    }
}
