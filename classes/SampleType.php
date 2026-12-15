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

    public function configSampleType($db, $params)
    {
        return $db->query('INSERT INTO sample_type_parameters (sample_type_id, parameter_id, required, minimum, maximum, instructions) VALUES (:sampleTypeId, :parameterId, :required, :minimum, :maximum, :instructions)', [
            'sampleTypeId' => $params['sample_type_id'],
            'parameterId' => $params['parameter_id'],
            'required' => $params['required'],
            'minimum' => $params['minimum'],
            'maximum' => $params['maximum'],
            'instructions' => $params['instructions']
        ]);
    }

    public static function getUnassignedParameters($db, $sampleTypeId)
    {

        return $db->query("
            SELECT 
                p.id,
                p.name
            FROM parameters p
            LEFT JOIN sample_type_parameters stp
                ON p.id = stp.parameter_id
                AND stp.sample_type_id = {$sampleTypeId}
            WHERE stp.parameter_id IS NULL
            AND p.active = 1;
        ")->get();
    }

    public static function getAssignedParameters($db, $sampleTypeId)
    {

        return $db->query("
            SELECT 
                stp.required,
                stp.minimum,
                stp.maximum,
                stp.instructions,
                p.id,
                p.name,
                p.short_code,
                p.measurement_unit
            FROM sample_type_parameters stp
            INNER JOIN parameters p
                ON stp.parameter_id = p.id 
            WHERE stp.sample_type_id = {$sampleTypeId}
        
        ")->get();
    }

    public static function editAssignedParameter($db, $assignment)
    {
        return $db->query(
            'UPDATE sample_type_parameters
             SET required = :required,
                 minimum = :minimum,
                 maximum = :maximum,
                 instructions = :instructions
             WHERE sample_type_id = :sampleTypeId
               AND parameter_id = :parameterId',
            [
                'required' => $assignment['required'],
                'minimum' => $assignment['minimum'],
                'maximum' => $assignment['maximum'],
                'instructions' => $assignment['instructions'],
                'sampleTypeId' => $assignment['sample_type_id'],
                'parameterId' => $assignment['parameter_id'],
            ]
        );
    }

    public static function addParameter($db, $params)
    {

        return $db->query('INSERT INTO sample_type_parameters (sample_type_id, parameter_id) VALUES (:sampleTypeId, :parameterId)', [
            'sampleTypeId' => $params['sample_type_id'],
            'parameterId' => $params['parameter_id']
        ]);
    }

    public static function deleteParameter($db, $params)
    {

        return $db->query('DELETE from sample_type_parameters WHERE sample_type_id = :sampleTypeId AND parameter_id = :parameterId', [
            'sampleTypeId' => $params['sample_type_id'],
            'parameterId' => $params['remove_parameter_id']
        ]);
    }
}
