<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataworkspublic\V20240518\Models\ListGitMergeRequestFileDetailsResponseBody\fileDetails;

use AlibabaCloud\Dara\Model;

class targetFile extends Model
{
    /**
     * @var string
     */
    public $authorEmail;

    /**
     * @var string
     */
    public $authorName;

    /**
     * @var string
     */
    public $commitId;

    /**
     * @var string
     */
    public $commitMessage;

    /**
     * @var int
     */
    public $committedTime;

    /**
     * @var string
     */
    public $content;

    /**
     * @var string
     */
    public $path;

    /**
     * @var string
     */
    public $spec;
    protected $_name = [
        'authorEmail' => 'AuthorEmail',
        'authorName' => 'AuthorName',
        'commitId' => 'CommitId',
        'commitMessage' => 'CommitMessage',
        'committedTime' => 'CommittedTime',
        'content' => 'Content',
        'path' => 'Path',
        'spec' => 'Spec',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->authorEmail) {
            $res['AuthorEmail'] = $this->authorEmail;
        }

        if (null !== $this->authorName) {
            $res['AuthorName'] = $this->authorName;
        }

        if (null !== $this->commitId) {
            $res['CommitId'] = $this->commitId;
        }

        if (null !== $this->commitMessage) {
            $res['CommitMessage'] = $this->commitMessage;
        }

        if (null !== $this->committedTime) {
            $res['CommittedTime'] = $this->committedTime;
        }

        if (null !== $this->content) {
            $res['Content'] = $this->content;
        }

        if (null !== $this->path) {
            $res['Path'] = $this->path;
        }

        if (null !== $this->spec) {
            $res['Spec'] = $this->spec;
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
        if (isset($map['AuthorEmail'])) {
            $model->authorEmail = $map['AuthorEmail'];
        }

        if (isset($map['AuthorName'])) {
            $model->authorName = $map['AuthorName'];
        }

        if (isset($map['CommitId'])) {
            $model->commitId = $map['CommitId'];
        }

        if (isset($map['CommitMessage'])) {
            $model->commitMessage = $map['CommitMessage'];
        }

        if (isset($map['CommittedTime'])) {
            $model->committedTime = $map['CommittedTime'];
        }

        if (isset($map['Content'])) {
            $model->content = $map['Content'];
        }

        if (isset($map['Path'])) {
            $model->path = $map['Path'];
        }

        if (isset($map['Spec'])) {
            $model->spec = $map['Spec'];
        }

        return $model;
    }
}
