<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Edsaic\V20230930\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Edsaic\V20230930\Models\BackupFileRequest\customScripts;

class BackupFileRequest extends Model
{
    /**
     * @var string[]
     */
    public $androidInstanceIdList;

    /**
     * @var bool
     */
    public $backupAll;

    /**
     * @var string
     */
    public $backupFileName;

    /**
     * @var string
     */
    public $backupFilePath;

    /**
     * @var string
     */
    public $backupType;

    /**
     * @var customScripts[]
     */
    public $customScripts;

    /**
     * @var string
     */
    public $description;

    /**
     * @var string[]
     */
    public $excludeAppList;

    /**
     * @var string[]
     */
    public $excludeSourceFilePathList;

    /**
     * @var string[]
     */
    public $sourceAppList;

    /**
     * @var string[]
     */
    public $sourceFilePathList;

    /**
     * @var string
     */
    public $uploadEndpoint;

    /**
     * @var string
     */
    public $uploadType;
    protected $_name = [
        'androidInstanceIdList' => 'AndroidInstanceIdList',
        'backupAll' => 'BackupAll',
        'backupFileName' => 'BackupFileName',
        'backupFilePath' => 'BackupFilePath',
        'backupType' => 'BackupType',
        'customScripts' => 'CustomScripts',
        'description' => 'Description',
        'excludeAppList' => 'ExcludeAppList',
        'excludeSourceFilePathList' => 'ExcludeSourceFilePathList',
        'sourceAppList' => 'SourceAppList',
        'sourceFilePathList' => 'SourceFilePathList',
        'uploadEndpoint' => 'UploadEndpoint',
        'uploadType' => 'UploadType',
    ];

    public function validate()
    {
        if (\is_array($this->androidInstanceIdList)) {
            Model::validateArray($this->androidInstanceIdList);
        }
        if (\is_array($this->customScripts)) {
            Model::validateArray($this->customScripts);
        }
        if (\is_array($this->excludeAppList)) {
            Model::validateArray($this->excludeAppList);
        }
        if (\is_array($this->excludeSourceFilePathList)) {
            Model::validateArray($this->excludeSourceFilePathList);
        }
        if (\is_array($this->sourceAppList)) {
            Model::validateArray($this->sourceAppList);
        }
        if (\is_array($this->sourceFilePathList)) {
            Model::validateArray($this->sourceFilePathList);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->androidInstanceIdList) {
            if (\is_array($this->androidInstanceIdList)) {
                $res['AndroidInstanceIdList'] = [];
                $n1 = 0;
                foreach ($this->androidInstanceIdList as $item1) {
                    $res['AndroidInstanceIdList'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->backupAll) {
            $res['BackupAll'] = $this->backupAll;
        }

        if (null !== $this->backupFileName) {
            $res['BackupFileName'] = $this->backupFileName;
        }

        if (null !== $this->backupFilePath) {
            $res['BackupFilePath'] = $this->backupFilePath;
        }

        if (null !== $this->backupType) {
            $res['BackupType'] = $this->backupType;
        }

        if (null !== $this->customScripts) {
            if (\is_array($this->customScripts)) {
                $res['CustomScripts'] = [];
                $n1 = 0;
                foreach ($this->customScripts as $item1) {
                    $res['CustomScripts'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->description) {
            $res['Description'] = $this->description;
        }

        if (null !== $this->excludeAppList) {
            if (\is_array($this->excludeAppList)) {
                $res['ExcludeAppList'] = [];
                $n1 = 0;
                foreach ($this->excludeAppList as $item1) {
                    $res['ExcludeAppList'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->excludeSourceFilePathList) {
            if (\is_array($this->excludeSourceFilePathList)) {
                $res['ExcludeSourceFilePathList'] = [];
                $n1 = 0;
                foreach ($this->excludeSourceFilePathList as $item1) {
                    $res['ExcludeSourceFilePathList'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->sourceAppList) {
            if (\is_array($this->sourceAppList)) {
                $res['SourceAppList'] = [];
                $n1 = 0;
                foreach ($this->sourceAppList as $item1) {
                    $res['SourceAppList'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->sourceFilePathList) {
            if (\is_array($this->sourceFilePathList)) {
                $res['SourceFilePathList'] = [];
                $n1 = 0;
                foreach ($this->sourceFilePathList as $item1) {
                    $res['SourceFilePathList'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->uploadEndpoint) {
            $res['UploadEndpoint'] = $this->uploadEndpoint;
        }

        if (null !== $this->uploadType) {
            $res['UploadType'] = $this->uploadType;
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
        if (isset($map['AndroidInstanceIdList'])) {
            if (!empty($map['AndroidInstanceIdList'])) {
                $model->androidInstanceIdList = [];
                $n1 = 0;
                foreach ($map['AndroidInstanceIdList'] as $item1) {
                    $model->androidInstanceIdList[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['BackupAll'])) {
            $model->backupAll = $map['BackupAll'];
        }

        if (isset($map['BackupFileName'])) {
            $model->backupFileName = $map['BackupFileName'];
        }

        if (isset($map['BackupFilePath'])) {
            $model->backupFilePath = $map['BackupFilePath'];
        }

        if (isset($map['BackupType'])) {
            $model->backupType = $map['BackupType'];
        }

        if (isset($map['CustomScripts'])) {
            if (!empty($map['CustomScripts'])) {
                $model->customScripts = [];
                $n1 = 0;
                foreach ($map['CustomScripts'] as $item1) {
                    $model->customScripts[$n1] = customScripts::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Description'])) {
            $model->description = $map['Description'];
        }

        if (isset($map['ExcludeAppList'])) {
            if (!empty($map['ExcludeAppList'])) {
                $model->excludeAppList = [];
                $n1 = 0;
                foreach ($map['ExcludeAppList'] as $item1) {
                    $model->excludeAppList[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['ExcludeSourceFilePathList'])) {
            if (!empty($map['ExcludeSourceFilePathList'])) {
                $model->excludeSourceFilePathList = [];
                $n1 = 0;
                foreach ($map['ExcludeSourceFilePathList'] as $item1) {
                    $model->excludeSourceFilePathList[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['SourceAppList'])) {
            if (!empty($map['SourceAppList'])) {
                $model->sourceAppList = [];
                $n1 = 0;
                foreach ($map['SourceAppList'] as $item1) {
                    $model->sourceAppList[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['SourceFilePathList'])) {
            if (!empty($map['SourceFilePathList'])) {
                $model->sourceFilePathList = [];
                $n1 = 0;
                foreach ($map['SourceFilePathList'] as $item1) {
                    $model->sourceFilePathList[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['UploadEndpoint'])) {
            $model->uploadEndpoint = $map['UploadEndpoint'];
        }

        if (isset($map['UploadType'])) {
            $model->uploadType = $map['UploadType'];
        }

        return $model;
    }
}
