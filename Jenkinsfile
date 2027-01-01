pipeline {
    agent any

    environment {
        AWS_DEFAULT_REGION = 'ap-south-1'
        EKS_CLUSTER = 'bakehub-cluster'
        IMAGE_NAME = 'bakehub'
    }

    stages {

        stage('Clone Code') {
            steps {
                git branch: 'main',
                    url: 'https://github.com/Saniya-Luhure/BakeHub-DevOps.git'
            }
        }

        stage('Build Docker Image') {
            steps {
                withCredentials([usernamePassword(
                    credentialsId: 'docker-creds',
                    usernameVariable: 'DOCKER_USER',
                    passwordVariable: 'DOCKER_PASS'
                )]) {
                    sh '''
                    docker build -t $DOCKER_USER/$IMAGE_NAME:$BUILD_NUMBER ./BakeHub
                    docker tag $DOCKER_USER/$IMAGE_NAME:$BUILD_NUMBER $DOCKER_USER/$IMAGE_NAME:latest
                    '''
                }
            }
        }

        stage('Push to Docker Hub') {
            steps {
                withCredentials([usernamePassword(
                    credentialsId: 'docker-creds',
                    usernameVariable: 'DOCKER_USER',
                    passwordVariable: 'DOCKER_PASS'
                )]) {
                    sh '''
                    echo "$DOCKER_PASS" | docker login -u "$DOCKER_USER" --password-stdin
                    docker push $DOCKER_USER/$IMAGE_NAME:$BUILD_NUMBER
                    docker push $DOCKER_USER/$IMAGE_NAME:latest
                    docker logout
                    '''
                }
            }
        }

        stage('Deploy to EKS') {
            steps {
                withCredentials([usernamePassword(
                    credentialsId: 'aws-creds',
                    usernameVariable: 'AWS_ACCESS_KEY_ID',
                    passwordVariable: 'AWS_SECRET_ACCESS_KEY'
                )]) {
                    withCredentials([usernamePassword(
                        credentialsId: 'docker-creds',
                        usernameVariable: 'DOCKER_USER',
                        passwordVariable: 'DOCKER_PASS'
                    )]) {
                        sh '''
                        aws eks update-kubeconfig --region $AWS_DEFAULT_REGION --name $EKS_CLUSTER

                        kubectl set image deployment/bakehub-deployment bakehub=$DOCKER_USER/$IMAGE_NAME:$BUILD_NUMBER

                        kubectl rollout status deployment/bakehub-deployment
                        '''
                    }
                }
            }
        }
    }
}
