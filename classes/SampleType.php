<?php

class SampleType
{

    ### Sample variables

    public $id;
    public $name;
    public $shortCode;
    public $samplingPoint;
    public $description;
    public $active;
    public $createdAt;
    public $updatedAt;

    public static function createSampleType($db, $params)
    {

        return $db->query(
            'INSERT INTO sample_types (name, short_code, sampling_point, description, active) VALUES (:name, :shortCode, :samplingPoint, :description, :active)',
            [
                'name' => $params['name'],
                'shortCode' => $params['short_code'],
                'samplingPoint' => $params['sampling_point'],
                'description' => $params['description'],
                'active' => $params['active']
            ]
        );
    }

    public static function editSampleType($db, $params)
    {

        return $db->query(
            'UPDATE sample_types SET  name = :name, short_code = :shortCode, sampling_point = :samplingPoint, description = :description, active = :active WHERE id = :id',
            [
                'name' => $params['name'],
                'shortCode' => $params['short_code'],
                'samplingPoint' => $params['sampling_point'],
                'description' => $params['description'],
                'active' => $params['active'],
                'id' => $params['id']
            ]
        );
    }

    public static function getAllSampleTypes($db)
    {

        $sampleTypes = $db->query('SELECT * from sample_types')->get();

        return $sampleTypes;
    }

    ### Get individual Sample Type

    public function getSampleType($db, $id)
    {
        $sampleType = $db->query("SELECT * from sample_types WHERE id = {$id}")->findOrFail();

        $this->id = $sampleType['id'];
        $this->name = $sampleType['name'];
        $this->shortCode = $sampleType['short_code'];
        $this->samplingPoint = $sampleType['sampling_point'];
        $this->description = $sampleType['description'];
        $this->active = $sampleType['active'];
        $this->createdAt = $sampleType['created_at'];
        $this->updatedAt = $sampleType['updated_at'];
    }

    public static function  bulkEditSampleType($db, $params)
    {

        if ($params['active'] === 1) {

            $isActive = 0;

            return $db->query('UPDATE sample_types SET active = :active WHERE id = :id', [
                'active' => $isActive,
                'id' => $params['id']
            ]);
        } elseif ($params['active'] === 0) {

            $isActive = 1;

            return $db->query('UPDATE sample_types SET active = :active WHERE id = :id', [
                'active' => $isActive,
                'id' => $params['id']
            ]);
        }
    }
}
