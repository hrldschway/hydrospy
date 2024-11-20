<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static BEGINNER()
 * @method static static INTERMEDIATE()
 * @method static static ADVANCED()
 * @method static static EXPERT()
 * @method static static INTRODUCTORY()
 * @method static static SPECIALIZED()
 * @method static static CERTIFICATION()
 * @method static static PROFESSIONAL_DEVELOPMENT()
 * @method static static SELF_PACED()
 * @method static static PROJECT_BASED()
 */
final class CourseLevel extends Enum
{
    const BEGINNER = 'Beginner';
    const INTERMEDIATE = 'Intermediate';
    const ADVANCED = 'Advanced';
    const EXPERT = 'Expert';
    const INTRODUCTORY = 'Introductory';
    const SPECIALIZED = 'Specialized';
    const CERTIFICATION = 'Certification';
    const PROFESSIONAL_DEVELOPMENT = 'Professional Development';
    const SELF_PACED = 'Self Paced';
    const PROJECT_BASED = 'Project Based';
}
