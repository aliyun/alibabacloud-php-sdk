<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataworkspublic\V20240518\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dataworkspublic\V20240518\Models\UpdateSkillRequest\visibilityScope;

class UpdateSkillRequest extends Model
{
    /**
     * @var string
     */
    public $bundleUrl;

    /**
     * @var string
     */
    public $description;

    /**
     * @var int
     */
    public $expectedVersion;

    /**
     * @var mixed[]
     */
    public $extra;

    /**
     * @var string
     */
    public $name;

    /**
     * @var bool
     */
    public $publishImmediately;

    /**
     * @var string
     */
    public $skillMdOverride;

    /**
     * @var string
     */
    public $versionNote;

    /**
     * @var visibilityScope
     */
    public $visibilityScope;
    protected $_name = [
        'bundleUrl' => 'BundleUrl',
        'description' => 'Description',
        'expectedVersion' => 'ExpectedVersion',
        'extra' => 'Extra',
        'name' => 'Name',
        'publishImmediately' => 'PublishImmediately',
        'skillMdOverride' => 'SkillMdOverride',
        'versionNote' => 'VersionNote',
        'visibilityScope' => 'VisibilityScope',
    ];

    public function validate()
    {
        if (\is_array($this->extra)) {
            Model::validateArray($this->extra);
        }
        if (null !== $this->visibilityScope) {
            $this->visibilityScope->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->bundleUrl) {
            $res['BundleUrl'] = $this->bundleUrl;
        }

        if (null !== $this->description) {
            $res['Description'] = $this->description;
        }

        if (null !== $this->expectedVersion) {
            $res['ExpectedVersion'] = $this->expectedVersion;
        }

        if (null !== $this->extra) {
            if (\is_array($this->extra)) {
                $res['Extra'] = [];
                foreach ($this->extra as $key1 => $value1) {
                    $res['Extra'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->publishImmediately) {
            $res['PublishImmediately'] = $this->publishImmediately;
        }

        if (null !== $this->skillMdOverride) {
            $res['SkillMdOverride'] = $this->skillMdOverride;
        }

        if (null !== $this->versionNote) {
            $res['VersionNote'] = $this->versionNote;
        }

        if (null !== $this->visibilityScope) {
            $res['VisibilityScope'] = null !== $this->visibilityScope ? $this->visibilityScope->toArray($noStream) : $this->visibilityScope;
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
        if (isset($map['BundleUrl'])) {
            $model->bundleUrl = $map['BundleUrl'];
        }

        if (isset($map['Description'])) {
            $model->description = $map['Description'];
        }

        if (isset($map['ExpectedVersion'])) {
            $model->expectedVersion = $map['ExpectedVersion'];
        }

        if (isset($map['Extra'])) {
            if (!empty($map['Extra'])) {
                $model->extra = [];
                foreach ($map['Extra'] as $key1 => $value1) {
                    $model->extra[$key1] = $value1;
                }
            }
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['PublishImmediately'])) {
            $model->publishImmediately = $map['PublishImmediately'];
        }

        if (isset($map['SkillMdOverride'])) {
            $model->skillMdOverride = $map['SkillMdOverride'];
        }

        if (isset($map['VersionNote'])) {
            $model->versionNote = $map['VersionNote'];
        }

        if (isset($map['VisibilityScope'])) {
            $model->visibilityScope = visibilityScope::fromMap($map['VisibilityScope']);
        }

        return $model;
    }
}
