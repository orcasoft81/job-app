<?php
namespace App\Services;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Spatie\PdfToText\Pdf;
use OpenAI\Laravel\Facades\OpenAI;
// use Spatie\PdfToText\PdfToText;
class ResumeAnalysisService
{
    public function extractResumeInformation(string $fileUrl): array
    {
        try{
        //Extract raw text from the resume pdf file, read pdf file and get the text
        $rawText=$this->extractTextFromPdf($fileUrl);

        Log::debug('Successfully extracted text from resume PDF.'.strlen($rawText).' characters found.');
        
        //Use opneAI to organize the text into a structured format
        $response=OpenAI::chat()->create([
            'model'=>'gpt-4o',
            'messages'=>[
                [
                    'role'=>'system',
                    'content'=>'You are an expert resume parser. You will extract key information from resumes including a summary, skills, work experience, and education. Provide the output in JSON format with the following keys: summary, skills, experience, education. Each key should contain relevant information extracted from the resume.'
                ],
                [
                    'role'=>'user',
                    'content'=>"Parse the following resume content and extract the information as a JSON Object with the exact keys: 'summary','skills','experience','education' the resume content is:($rawText). Return an empty string for the key that if not found"
                ]
            ],
            'response_format'=>[
                'type'=>'json_object'
            ],
            'temperature'=>0.1,
        ]);
        //Output: Summary, Skilld, Experience, Education as JSON response
        $result=$response->choices[0]->message->content;
        Log::debug('OpenAI response for resume parsing: '.$result);
        $parsedResult=json_decode($result,true);

        if (json_last_error()===JSON_ERROR_NONE){ 
            Log::error('Failed to parse OpenAI response as JSON: '.json_last_error_msg());
            throw new \Exception('Failed to parse OpenAI response ');
        }

        //validate the parsed result
        $requiredKeys=['summary','skills','experience','education'];
        $missingKeys=array_diff($requiredKeys,array_keys($parsedResult));
        if (!empty($missingKeys)){
            Log::error('Missing keys in OpenAI response: '.implode(', ',$missingKeys));
            throw new \Exception('Incomplete data from resume parsing');
        }
        return [
            // 'raw_text' => $rawText,
            'summary' =>$parsedResult['summary']??'',
            'skills' => $parsedResult['skills']??'',
            'experience' => $parsedResult['experience']??'',
            'education' => $parsedResult['education']??'',
        ];
    }catch (\Exception $e){
        Log::error('Error during resume analysis: '.$e->getMessage());
        return [
            'summary' =>'',
            'skills' => '',
            'experience' => '',
            'education' => '',
        ];
    }
    }

    public function analyzeResume($jobVacancy,$resumeData): array
    {
        try{
            $jobDetails=json_encode([
                'job_title'=>$jobVacancy->title,
                'job_description'=>$jobVacancy->description,
                'job_location'=>$jobVacancy->location,
                'job_type'=>$jobVacancy->type,
                'job_salary'=>$jobVacancy->salary,
            ]);

            $resumeDetails=json_encode($resumeData);
            //Use OpenAI to evaluate the resume against the job vacancy
            $response = OpenAI::chat()->create([
                'model' => 'gpt-4o',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => "You are an expert HR professional and job recruiter. You are given a job vacancy and a resume. 
            You MUST output results strictly in valid JSON format.

            You will assess how well a resume matches a job vacancy description. Provide:
            - a fit score from 0 to 100
            - strengths
            - weaknesses
            - suggestions for improvement

            Respond ONLY in JSON format.

            Return a JSON object with the keys:
            - aiGeneratedScore
            - aiGeneratedFeedback

            The AI-generated feedback should be detailed and specific to the job and the candidate's resume."
                    ],
                    [
                        'role' => 'user',
                        'content' => "Please evaluate this job application. Job details: ($jobDetails). Resume details: ($resumeDetails)."
                    ]
                ],
                'response_format' => [
                    'type' => 'json_object'
                ],
                'temperature' => 0.1,
            ]);
            $result=$response->choices[0]->message->content;
            Log::debug('OpenAI response for resume analysis: '.$result);
            $parsedResult=json_decode($result,true);
            
            if (json_last_error()!==JSON_ERROR_NONE){
                Log::error('Failed to parse OpenAI response as JSON: '.json_last_error_msg());
                throw new \Exception('Failed to parse OpenAI response ');
            }

            if (!isset($parsedResult['aiGeneratedScore']) || !isset($parsedResult['aiGeneratedFeedback'])){
                Log::error('Missing keys in OpenAI response for resume analysis.');
                throw new \Exception('Incomplete data from resume analysis');
            }
            return [
                'aiGeneratedScore' =>$parsedResult['aiGeneratedScore'],
                'aiGeneratedFeedback' =>$parsedResult['aiGeneratedFeedback'],
            ];

        }
        catch (\Exception $e){
            Log::error('Error during resume analysis for job vacancy: '.$e->getMessage());
            return [
                'aiGeneratedScore' =>0,
                'aiGeneratedFeedback' =>'An error occurred during resume analysis.',
            ];
        }

    }
    private function extractTextFromPdf(string $fileUrl): string
    {
        //Spati PDF Extract text
        $tempFile=tempnam(sys_get_temp_dir(), 'resume');

        $filePath = parse_url($fileUrl, PHP_URL_PATH);
        if (!$filePath ) {
            throw new \Exception("Invalid file URL");
        }
        $filename=basename($filePath);
        $storagePath="resumes/{$filename}";

        if (!Storage::disk('cloud')->exists($storagePath)) {
            throw new \Exception("File does not exist in cloud storage");
        }

        $pdfContent = Storage::disk('cloud')->get($storagePath);
        if (!$pdfContent) {
            throw new \Exception("Failed to retrieve file from cloud storage");
        }

        file_put_contents($tempFile, $pdfContent);

        //check if pdf to text library is installed
        $pdfToTextPath=['/opt/homebrew/bin/pdftotext','/usr/bin/pdftotext','/usr/local/bin/pdftotext'];
        $pdfToTextAvailable=false;
        foreach($pdfToTextPath as $path){
            if(file_exists($path)){
                $pdfToTextAvailable=true;
                break;
            }
        }
        if(!$pdfToTextAvailable){
            throw new \Exception("PDF to Text library is not installed on the server.");
        }

        // Extract text from the PDF file using Spatie PDF Extractor or any other library
        $instance=new Pdf();
        $file=$instance->setPdf($tempFile);
        $text=$file->text();
        
        // Delete the temporary file
        unlink($tempFile);

        return $text;
    }
}